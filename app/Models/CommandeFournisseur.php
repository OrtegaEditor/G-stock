<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommandeFournisseur extends Model
{
    use HasFactory;

    protected $fillable = [
        'fournisseur_id',
        'date_commande',
        'type',
        'statut',
        'montant_total',
        'notes',
    ];
    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function lignes()
{
    // On précise bien la clé étrangère car elle ne suit pas le nom standard Laravel
    return $this->hasMany(ConcernerCFour::class, 'commande_fournisseur_id');
}

}