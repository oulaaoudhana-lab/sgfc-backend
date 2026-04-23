<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    protected $fillable = ['type', 'date', 'consommation', 'montant', 'quartier_id', 'user_id'];
    protected $casts = ['date' => 'date'];
}