<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_semesters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->unsignedTinyInteger('semester');
            $table->string('kelas', 20);
            $table->string('tahun_ajaran', 9);
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'semester']);
        });

        Schema::create('student_grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_semester_id')->constrained('student_semesters')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->restrictOnDelete();
            $table->decimal('nilai', 5, 2);
            $table->timestamps();

            $table->unique(['student_semester_id', 'subject_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_grades');
        Schema::dropIfExists('student_semesters');
    }
};
