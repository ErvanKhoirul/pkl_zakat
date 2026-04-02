<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('distributions', function (Blueprint $table) {
            $table->id();

            // foreign key ke recipients
            $table->foreignId('recipient_id')
                ->constrained('recipients')
                ->cascadeOnDelete();

            // foreign key ke programs
            $table->foreignId('program_id')
                ->nullable()
                ->constrained('programs')
                ->nullOnDelete(); // lebih rapi daripada ->onDelete('set null')

            // foreign key ke jenis_zakats
            $table->foreignId('jenis_zakat_id')
                ->constrained('jenis_zakats') // tabel biasanya plural
                ->cascadeOnDelete();

            $table->decimal('amount', 15, 2);
            $table->date('date');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('distributions');
    }
};
