<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Fournisseur; 

class Produit extends Model
{
    use HasFactory;

    // ⚡ Ici on met les champs qu’on peut remplir via create() ou update()
    protected $fillable = [
        'libelle',
        'fournisseur_id',
        'prix_unitaire_achat',
        'quantite_initiale',
        'unite',
        'stock_actuel'
    ];

    // pour gérer les fournisseurs facilement
    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }
}
?>
