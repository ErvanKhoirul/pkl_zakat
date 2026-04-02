<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('wakaf_assets', function (Blueprint $table) {
            $table->id();

            // Nama aset wakaf (manual)
            $table->string('nama_aset');

            // Jenis aset (Tanah, Bangunan, dll)
            $table->string('asset_type');

            // Nilai aset
            $table->decimal('value', 15, 2);

            // Lokasi aset
            $table->text('location');

            // Deskripsi tambahan
            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wakaf_assets');
    }
};
