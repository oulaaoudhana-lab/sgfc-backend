<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alerte extends Model
{
    protected $fillable = ['facture_id', 'message', 'niveau'];

    public function facture() { return $this->belongsTo(Facture::class); }
}