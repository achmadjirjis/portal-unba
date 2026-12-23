<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel modul khusus Project 1: agenda kalender akademik.
 * Ditulis portabel (MySQL, PostgreSQL, SQLite): kategori dan semester memakai string,
 * pilihan nilainya dijaga oleh validasi di Form Request, bukan enum database.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_events', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('slug')->unique();
            $table->string('category', 30);          // perkuliahan, ujian, registrasi, libur, wisuda, kegiatan
            $table->string('semester', 10);          // ganjil, genap, pendek
            $table->string('academic_year', 9);      // contoh: 2026/2027
            $table->date('start_date');
            $table->date('end_date')->nullable();    // kosong = agenda satu hari
            $table->string('location', 150)->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_published')->default(true);
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();

            $table->index(['academic_year', 'semester']);
            $table->index('start_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_events');
    }
};
