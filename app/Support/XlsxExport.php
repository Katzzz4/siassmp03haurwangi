<?php

namespace App\Support;

use DateTimeInterface;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Shared\Date as XlDate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Pembuat berkas Excel (.xlsx) berformat tabel untuk semua fitur ekspor SIAS.
 *
 * $columns : [[label, jenis], ...] dengan jenis: text | center | int | date
 * $rows    : array berisi array nilai, urutannya sama dengan $columns
 *            (kolom "No" dibuat otomatis, jangan disertakan)
 * $colors  : [indeks_kolom => [nilai => 'RRGGBB']] untuk mewarnai teks status (indeks mulai 0, tanpa kolom No)
 */
class XlsxExport
{
    private const NAVY = '1E1B4B';
    private const HEADER_BG = '4F46E5';
    private const ZEBRA = 'F5F7FF';
    private const BORDER = 'CBD5E1';

    public static function filterInfo(array $filters, array $labels = []): ?string
    {
        $parts = [];
        foreach ($filters as $key => $value) {
            if ($value === null || $value === '') {
                continue;
            }
            $parts[] = ($labels[$key] ?? ucfirst((string) $key)) . ': ' . $value;
        }

        return $parts ? 'Filter: ' . implode('; ', $parts) : null;
    }

    public static function download(
        string $filename,
        string $sheetTitle,
        string $judul,
        array $info,
        array $columns,
        iterable $rows,
        array $colors = []
    ): StreamedResponse {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getProperties()->setCreator('SIAS SMPN 03 Haurwangi')->setTitle($judul);
        $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(11);

        $ws = $spreadsheet->getActiveSheet();
        $ws->setTitle(mb_substr($sheetTitle, 0, 31));
        $ws->setShowGridlines(false);

        // Kolom "No" selalu di depan.
        array_unshift($columns, ['No', 'center']);
        $colCount = count($columns);
        $lastCol = Coordinate::stringFromColumnIndex($colCount);

        // ---------- Judul dan keterangan
        $ws->setCellValue('A1', 'SMP NEGERI 3 HAURWANGI');
        $ws->mergeCells("A1:{$lastCol}1");
        $ws->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 15, 'color' => ['rgb' => self::NAVY]],
        ]);
        $ws->getRowDimension(1)->setRowHeight(24);

        $ws->setCellValue('A2', $judul);
        $ws->mergeCells("A2:{$lastCol}2");
        $ws->getStyle('A2')->applyFromArray([
            'font' => ['bold' => true, 'size' => 12, 'color' => ['rgb' => self::HEADER_BG]],
        ]);

        $row = 3;
        $info[] = 'Dicetak: ' . now()->format('d-m-Y H:i') . ' oleh ' . (auth()->user()->name ?? '-');
        foreach ($info as $line) {
            $ws->setCellValue("A{$row}", $line);
            $ws->mergeCells("A{$row}:{$lastCol}{$row}");
            $ws->getStyle("A{$row}")->applyFromArray([
                'font' => ['italic' => true, 'size' => 10, 'color' => ['rgb' => '64748B']],
            ]);
            $row++;
        }
        $row++; // baris kosong pemisah
        $headerRow = $row;

        // ---------- Header tabel
        foreach ($columns as $i => [$label]) {
            $ws->setCellValueExplicit(
                Coordinate::stringFromColumnIndex($i + 1) . $headerRow,
                $label,
                DataType::TYPE_STRING
            );
        }
        $headerRange = "A{$headerRow}:{$lastCol}{$headerRow}";
        $ws->getStyle($headerRange)->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::HEADER_BG]],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => self::BORDER]]],
        ]);
        $ws->getRowDimension($headerRow)->setRowHeight(26);

        // ---------- Isi tabel
        $widths = [];
        foreach ($columns as $i => [$label]) {
            $widths[$i] = mb_strlen($label);
        }

        $r = $headerRow;
        $no = 0;
        foreach ($rows as $values) {
            $r++;
            $no++;
            array_unshift($values, $no);

            foreach ($columns as $i => [, $kind]) {
                $coord = Coordinate::stringFromColumnIndex($i + 1) . $r;
                $v = $values[$i] ?? null;

                if ($kind === 'date' && $v instanceof DateTimeInterface) {
                    $ws->setCellValue($coord, XlDate::PHPToExcel($v));
                    $ws->getStyle($coord)->getNumberFormat()->setFormatCode('dd-mm-yyyy');
                    $len = 10;
                } elseif (($kind === 'int' || ($kind === 'center' && $i === 0)) && is_numeric($v)) {
                    $ws->setCellValueExplicit($coord, $v, DataType::TYPE_NUMERIC);
                    $len = mb_strlen((string) $v);
                } else {
                    // Selalu teks: NIS/NISN tidak kehilangan angka nol dan tidak dibaca sebagai rumus.
                    $text = ($v === null || $v === '') ? '-' : (string) $v;
                    $ws->setCellValueExplicit($coord, $text, DataType::TYPE_STRING);
                    $len = mb_strlen($text);
                }
                $widths[$i] = max($widths[$i], $len);

                if (isset($colors[$i - 1]) && $i > 0) {
                    $hex = $colors[$i - 1][(string) $v] ?? null;
                    if ($hex) {
                        $ws->getStyle($coord)->getFont()->setBold(true)->getColor()->setRGB($hex);
                    }
                }
            }
        }
        $lastRow = max($r, $headerRow);

        if ($r > $headerRow) {
            $dataRange = "A" . ($headerRow + 1) . ":{$lastCol}{$lastRow}";
            $ws->getStyle($dataRange)->applyFromArray([
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => self::BORDER]]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            ]);

            // Perataan per kolom + warna selang-seling.
            foreach ($columns as $i => [, $kind]) {
                $col = Coordinate::stringFromColumnIndex($i + 1);
                $ws->getStyle("{$col}" . ($headerRow + 1) . ":{$col}{$lastRow}")
                    ->getAlignment()
                    ->setHorizontal(in_array($kind, ['center', 'int', 'date'], true)
                        ? Alignment::HORIZONTAL_CENTER
                        : Alignment::HORIZONTAL_LEFT);
            }
            for ($z = $headerRow + 2; $z <= $lastRow; $z += 2) {
                $ws->getStyle("A{$z}:{$lastCol}{$z}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::ZEBRA);
            }
        }

        // ---------- Lebar kolom
        foreach ($widths as $i => $len) {
            $ws->getColumnDimension(Coordinate::stringFromColumnIndex($i + 1))
                ->setWidth(max(6, min($len + 3, 45)));
        }

        // ---------- Fitur tabel: bekukan header, filter, pengaturan cetak
        $ws->freezePane('A' . ($headerRow + 1));
        $ws->setAutoFilter("A{$headerRow}:{$lastCol}{$lastRow}");

        $ws->getPageSetup()
            ->setOrientation(PageSetup::ORIENTATION_LANDSCAPE)
            ->setPaperSize(PageSetup::PAPERSIZE_A4)
            ->setFitToPage(true)
            ->setFitToWidth(1)
            ->setFitToHeight(0);
        $ws->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd($headerRow, $headerRow);
        $ws->getHeaderFooter()->setOddFooter('&L&8SIAS SMPN 03 Haurwangi&R&8Halaman &P dari &N');

        return response()->streamDownload(function () use ($spreadsheet) {
            (new Xlsx($spreadsheet))->save('php://output');
            $spreadsheet->disconnectWorksheets();
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
