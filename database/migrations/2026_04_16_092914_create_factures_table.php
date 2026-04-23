<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    protected $fillable = ['type', 'date', 'consommation', 'montant', 'quartier_id', 'user_id'];
    protected $casts    = ['date' => 'date', 'consommation' => 'float', 'montant' => 'float'];

    public function quartier() { return $this->belongsTo(Quartier::class); }
    public function user()     { return $this->belongsTo(User::class); }
    public function alerte()   { return $this->hasOne(Alerte::class); }
}