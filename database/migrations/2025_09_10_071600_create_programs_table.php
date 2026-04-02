<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_program'); // ganti name jadi nama_program biar konsisten
            $table->text('deskripsi')->nullable();
            $table->decimal('anggaran', 15, 2)->default(0);       // budget_required
            $table->decimal('dana_terkumpul', 15, 2)->default(0); // budget_collected
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->string('foto')->nullable();                              // kolom gambar
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif'); // ✅ status
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
