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
        Schema::create('fractionnements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produit_id')
                  ->constrained('produits')
                  ->onDelete('restrict');                   // Le produit parent qui est fractionné

            $table->foreignId('produit_fils_id')
                  ->nullable()
                  ->constrained('produit_fils')
                  ->onDelete('set null');                   // Un des lots créés (nullable car plusieurs possibles)

            $table->decimal('quantite_utilisee_pere', 10, 2); // Quantité prélevée sur le parent (ex: 12.5 kg)
            $table->decimal('resultat_quantite_totale_fils', 10, 2); // Somme des quantités des lots créés
            $table->timestamps();
            $table->softDeletes();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fractionnements');
    }
};