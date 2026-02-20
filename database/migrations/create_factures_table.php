<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('factures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commande_id')
                  ->constrained('commande_clients')               // ou 'commande_clients' si tu préfères garder la séparation
                  ->onDelete('cascade');                   // la facture disparaît si la commande est supprimée
            $table->date('date_facture');
            $table->decimal('montant', 15, 2);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('factures');
    }
};
