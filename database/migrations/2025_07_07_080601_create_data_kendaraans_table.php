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
        Schema::create('data_kendaraans', function (Blueprint $table) {
            $table->id();
            $table->varchar('no_polisi')->unique();
            $table->varchar('jenis_kendaraan', ['mobil', 'motor', 'truk', 'bus']);
            $table->varchar('pemilik');
            $table->varchar('status_pemilik', ['aktif,non_aktif']);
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
        Schema::dropIfExists('data_kendaraans');
    }
};
