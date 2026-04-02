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
        Schema::create('zakats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donor_id')->constrained('donors')->onDelete('cascade');                        
            $table->foreignId('program_id')->constrained('programs')->onDelete('cascade');                    
            $table->foreignId('distribution_id')->nullable()->constrained('distributions')->onDelete('set null'); 
            $table->decimal('jumlah', 15, 2);                                                                 
            $table->string('metode')->nullable();                                                             
            $table->date('tanggal')->nullable();        
            $table->timestamps();
                                                     
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('zakats');
    }
};
