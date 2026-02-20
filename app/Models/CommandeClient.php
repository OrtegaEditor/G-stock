<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CommandeClient extends Model
{
    use SoftDeletes;

    protected $table = 'commande_clients';

    protected $fillable = [
        'client_id',
        'date_commande',
        'type',
        'statut',
        'montant_total',
        'notes',
    ];
    public function lignes()
    {
        return $this->hasMany(ConcernerCClient::class, 'commande_client_id');
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
