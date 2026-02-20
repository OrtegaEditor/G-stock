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
        Schema::create('produits', function (Blueprint $table) {
            $table->id();
            $table->string('libelle');                     // nom du produit brut (ex: quartier de boeuf)
            $table->foreignId('fournisseur_id')
                  ->constrained('fournisseurs')
                  ->onDelete('restrict');                  // lien vers fournisseur
            $table->decimal('prix_unitaire_achat', 15, 2);
            $table->decimal('quantite_initiale', 10, 2);   // quantité totale reçue (ex: 50 kg)
            $table->string('unite')->default('kg');        // kg, pièce, caisse, etc.
            $table->decimal('stock_actuel', 10, 2)->default(0); // stock restant
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};