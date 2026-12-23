<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ItemController extends Controller
{
    private function rules(bool $baru): array
    {
        $rules = [
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['required', Rule::in(Item::KATEGORI)],
            'jenis' => ['required', Rule::in(Item::jenisUntuk(request('kategori')))],
            'boleh_dipinjam' => ['required', 'boolean'],
            'jumlah' => ['required', 'integer', 'min:0', 'max:100000'],
            'stok_minimum' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'kondisi' => ['required', Rule::in(array_keys(Item::KONDISI))],
            'lokasi' => ['required', 'string', 'max:255'],
            'tanggal_perolehan' => ['nullable', 'date'],
            'sumber' => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string', 'max:2000'],
        ];

        // Stok hanya boleh berubah lewat mutasi barang, bukan lewat formulir ubah.
        if (! $baru) {
            unset($rules['jumlah']);
        }

        return $rules;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['q', 'kategori', 'jenis', 'kondisi', 'lokasi', 'pinjam', 'menipis']);

        $items = Item::with('latestCheck')
            ->withDipinjam()
            ->filter($filters)
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('items.index', ['items' => $items, 'filters' => $filters]);
    }

    public function create()
    {
        return view('items.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true));

        $jumlahAwal = (int) $data['jumlah'];
        $data['jumlah'] = 0;
        $data['stok_minimum'] = (int) ($data['stok_minimum'] ?? 0);
        $data['created_by'] = $request->user()->id;

        $item = DB::transaction(function () use ($data, $jumlahAwal) {
            $item = Item::create($data);
            $item->update(['kode' => 'INV-' . str_pad($item->id, 4, '0', STR_PAD_LEFT)]);

            if ($jumlahAwal > 0) {
                StockMovement::record($item->id, 'masuk', $jumlahAwal, [
                    'kategori' => 'saldo_awal',
                    'tanggal' => $data['tanggal_perolehan'] ?? now()->toDateString(),
                    'keterangan' => 'Saldo awal saat barang dicatat',
                ]);
            }

            return $item;
        });

        ActivityLog::record('barang_tambah', "Menambah barang {$item->kode}: {$item->nama}");

        return redirect()->route('items.show', $item)->with('success', 'Barang berhasil disimpan.');
    }

    public function show(Item $item)
    {
        $item->load('checks.pemeriksa', 'creator');

        return view('items.show', [
            'item' => $item,
            'movements' => $item->movements()->with('pencatat')->take(10)->get(),
            'loans' => $item->loans()->with('pencatat')->take(5)->get(),
        ]);
    }

    public function edit(Item $item)
    {
        return view('items.edit', ['item' => $item]);
    }

    public function update(Request $request, Item $item)
    {
        $data = $request->validate($this->rules(false));
        $data['stok_minimum'] = (int) ($data['stok_minimum'] ?? 0);
        $item->update($data);

        ActivityLog::record('barang_ubah', "Mengubah barang {$item->kode}: {$item->nama}");

        return redirect()->route('items.show', $item)->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Item $item)
    {
        $dipinjam = $item->jumlahDipinjam();
        if ($dipinjam > 0) {
            return back()->withErrors(['item' => "Barang ini masih dipinjam ({$dipinjam} unit). Catat pengembaliannya lebih dulu sebelum menghapus barang."]);
        }

        $label = "{$item->kode}: {$item->nama}";
        $item->delete();

        ActivityLog::record('barang_hapus', "Menghapus barang {$label}");

        return redirect()->route('items.index')->with('success', 'Barang berhasil dihapus.');
    }
}
