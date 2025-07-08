<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('kendaraan_masuks', function (Blueprint $table) {
            $table->id();
            $table->timestamp('waktu_masuk');
            $table->string('status', ['masuk', 'keluar']);
            $table->foregid('id_kendaraan')->constrained('data_kendaraans')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('kendaraan_masuks');
    }
};
