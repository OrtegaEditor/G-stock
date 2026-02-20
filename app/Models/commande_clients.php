<?php

namespace App\Models;
use SoftDeletes;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class commande_clients extends Model
{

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
