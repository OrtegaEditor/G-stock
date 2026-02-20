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
        Schema::create('produit_fils', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produit_id')
                  ->constrained('produits')
                  ->onDelete('restrict');                  // Lien vers le produit parent
            $table->string('libelle_fils');                 // Ex: "Steak 5kg", "Tomates lot 3kg"
            $table->decimal('unite_pere', 10, 2);           // Quantité prélevée sur le parent (ex: 5.00 kg)
            $table->decimal('unite_fils', 10, 2);           // Quantité du lot créé (ex: 5.00)
            $table->string('unite');         // Unité commune (kg, pièce, etc.)
            $table->decimal('prix_unitaire_vente', 15, 2);  // Prix de vente par unité
            $table->decimal('prix_total', 15, 2)->nullable(); // Calculé : unite_fils × prix_unitaire_vente
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produitfils');
    }
};
