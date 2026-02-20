<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CommandeFournisseur extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Champs autorisés en insertion (Mass Assignment)
     */
    protected $fillable = [
        'fournisseur_id',
        'date_commande',
        'type',
        'statut',
        'montant_total',
        'notes',
    ];

    /**
     * Casts automatiques
     */
    protected $casts = [
        'date_commande' => 'date',
        'montant_total' => 'decimal:2',
    ];

    /**
     * Relations
     */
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