<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;

    protected $fillable = ['name', 'email', 'password', 'role', 'quartier_id'];
    protected $hidden   = ['password', 'remember_token'];

    public function quartier() { return $this->belongsTo(Quartier::class); }
    public function factures() { return $this->hasMany(Facture::class); }

    public function isAdmin()     { return $this->role === 'admin'; }
    public function isDirecteur() { return $this->role === 'directeur'; }
    public function isEmploye()   { return $this->role === 'employe'; }
}