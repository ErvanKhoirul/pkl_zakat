<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
      Schema::create('donors', function (Blueprint $table) {
    $table->id();
    $table->string('nama')->nullable();
    $table->string('nama_keluarga')->nullable();
    $table->string('alamat')->nullable();
    $table->string('no_telepon')->nullable();
    $table->string('sosial_media')->nullable();
    $table->string('tipe_donatur')->nullable();
    $table->string('donatur')->nullable();
    

            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donors');
    }
};
