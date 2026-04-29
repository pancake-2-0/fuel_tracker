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
        Schema::create('refuels', function (Blueprint $table) {
            $table->id();
            // Creiamo il legame: ogni rifornimento appartiene a un veicolo
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');

            $table->integer('kms'); // Chilometri totali sul contachilometri
            $table->decimal('liters', 8, 2); // Quanti litri hai messo
            $table->decimal('price_per_liter', 8, 3); // Prezzo al litro (spesso ha 3 decimali)
            $table->decimal('total_cost', 8, 2); // Quanto hai pagato in totale
            $table->date('date'); // Quando l'hai fatto
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('refuels');
    }
};
