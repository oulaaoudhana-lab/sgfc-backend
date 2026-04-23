<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quartier extends Model
{
    protected $fillable = ['nom', 'adresse'];

    public function factures() { return $this->hasMany(Facture::class); }
    public function users()    { return $this->hasMany(User::class); }
}