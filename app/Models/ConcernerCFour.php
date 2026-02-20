<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConcernerCFour extends Model
{
    use HasFactory;

    protected $fillable = [
        'commande_fournisseur_id',
        'produit_id',
        'quantite',
        'prix_unitaire',
        'montant_ligne',
        // ajoute 'created_at' et 'updated_at' si tu veux, mais ce n’est pas obligatoire
    ];
    public function produit()
    {
        // On lie la ligne au produit via la colonne produit_id
        return $this->belongsTo(Produit::class, 'produit_id');
    }
}
