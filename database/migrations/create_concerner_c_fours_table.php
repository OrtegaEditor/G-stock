<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('concerner_c_fours', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commande_fournisseur_id')
                  ->constrained('commande_fournisseurs')
                  ->onDelete('cascade');
            $table->foreignId('produit_id')
                  ->constrained('produits')
                  ->onDelete('restrict');
            $table->decimal('quantite', 10, 2);
            $table->decimal('prix_unitaire', 15, 2);
            $table->decimal('montant_ligne', 15, 2)->nullable();  // quantite × prix_unitaire
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('concerner_c_fours');
    }
};
