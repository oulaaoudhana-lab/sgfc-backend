<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Quartier;
use App\Models\Seuil;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Créer les quartiers
        Quartier::create(['nom' => 'Centre', 'adresse' => 'Centre, Commune']);
        Quartier::create(['nom' => 'Ichet', 'adresse' => 'Ichet, Commune']);
        Quartier::create(['nom' => 'Imi Ougadir', 'adresse' => 'Imi Ougadir, Commune']);
        Quartier::create(['nom' => 'Imi Outou', 'adresse' => 'Imi Outou, Commune']);

        // Créer les seuils
        Seuil::create(['type' => 'eau', 'valeur' => 200]);
        Seuil::create(['type' => 'electricite', 'valeur' => 500]);
        Seuil::create(['type' => 'internet', 'valeur' => 100]);

        // Créer les utilisateurs
        User::create([
            'name' => 'Admin System',
            'email' => 'admin@sgfc.ma',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'quartier_id' => 1
        ]);

        User::create([
            'name' => 'Youssef Directeur',
            'email' => 'directeur@sgfc.ma',
            'password' => Hash::make('password'),
            'role' => 'directeur',
            'quartier_id' => 1
        ]);

        User::create([
            'name' => 'Ahmed Employé',
            'email' => 'employe@sgfc.ma',
            'password' => Hash::make('password'),
            'role' => 'employe',
            'quartier_id' => 1
        ]);

        User::create([
            'name' => 'Fatima Zahra',
            'email' => 'fatima@sgfc.ma',
            'password' => Hash::make('password'),
            'role' => 'employe',
            'quartier_id' => 2
        ]);
    }
}