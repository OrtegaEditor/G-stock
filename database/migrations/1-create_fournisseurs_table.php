<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fournisseurs', function (Blueprint $table) {
            $table->id();
            $table->string('nom');                          // nom du fournisseur
            $table->string('adresse')->nullable();          // adresse physique
            $table->string('ville')->nullable();
            $table->string('telephone')->nullable();        // contact principal
            $table->string('email')->nullable()->unique();  // email pour commandes/factures
            $table->boolean('actif')->default(true);        // actif/inactif (utile pour filtrer)
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fournisseurs');
    }
};
