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
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();

            // Relasi ke Donor
            $table->foreignId('donor_id')
                ->constrained('donors')
                ->onDelete('cascade');

            // Relasi ke Jenis Zakat
            $table->foreignId('jenis_zakat_id')
                ->constrained('jenis_zakats')
                ->onDelete('cascade');

            // Nominal
            $table->decimal('amount', 15, 2);

            // Tanggal transaksi
            $table->date('date');

            // Metode pembayaran
            $table->enum('payment_method', ['cash', 'transfer', 'online']);

            // Status transaksi
            $table->enum('status', ['pending', 'confirmed', 'rejected'])
                ->default('pending');

            // Catatan tambahan
            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
