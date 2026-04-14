<?php

namespace Database\Seeders;

use App\Models\Etablissement;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $etab = Etablissement::create([
            'nom' => 'Imperial Academy',
            'couleur_primaire' => '#00355f',
            'couleur_secondaire' => '#2d4add',
            'couleur_tertiaire' => '#003b32',
        ]);

        \App\Models\ChatChannel::create([
            'name' => 'General Chat',
            'type' => 'global',
            'etablissement_id' => $etab->id,
        ]);

        User::create([
            'name' => 'System SuperAdmin',
            'email' => 'superadmin@validetu.com',
            'identifiant' => 'SA-001',
            'password' => Hash::make('password'),
            'role' => 'superadmin',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Admin Test',
            'email' => 'admin@imperial.edu',
            'identifiant' => 'ADM-001',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'etablissement_id' => $etab->id,
            'is_active' => true,
        ]);
        
        // Création d'un étudiant de test non actif
        User::create([
            'name' => 'Julian Vose',
            'email' => 'julian@imperial.edu',
            'identifiant' => 'STU-001',
            'role' => 'student',
            'etablissement_id' => $etab->id,
            'is_active' => false,
        ]);
    }
}
