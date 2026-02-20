<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes; // ← ajouté si tu utilises softDeletes

class ConcernerCClient extends Model
{
    use HasFactory;
    // use SoftDeletes; // ← ajouté si tu utilises softDeletes (optionnel mais recommandé)

    /**
     * Le nom de la table associée au modèle.
     *
     * @var string
     */
    protected $table = 'concerner_c_clients';

    /**
     * Les attributs qui sont mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'commande_client_id',
        'produit_id',
        'quantite',
        'prix_unitaire',
        'montant_ligne',
    ];

    /**
     * Les attributs qui doivent être castés.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'quantite'      => 'decimal:2',
        'prix_unitaire' => 'decimal:2',
        'montant_ligne' => 'decimal:2',
    ];

    /**
     * Relation avec le produit.
     */
    public function produit()
    {
        return $this->belongsTo(Produit::class, 'produit_id');
    }

    /**
     * Relation avec la commande client.
     */
    public function commande()
    {
        return $this->belongsTo(CommandeClient::class, 'commande_client_id');
    }


}