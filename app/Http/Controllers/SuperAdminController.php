<?php

namespace App\Http\Controllers;

use App\Models\Etablissement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SuperAdminController extends Controller
{
    public function index()
    {
        $etablissements = Etablissement::withCount('users')->get();
        return view('superadmin.etablissements.index', compact('etablissements'));
    }

    public function create()
    {
        return view('superadmin.etablissements.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'admin_name' => 'required|string|max:255',
            'admin_email' => 'required|email|unique:users,email',
            'admin_identifiant' => 'required|string|unique:users,identifiant',
        ]);

        $etab = Etablissement::create([
            'nom' => $request->nom,
            'couleur_primaire' => '#00355f',
            'couleur_secondaire' => '#2d4add',
            'couleur_tertiaire' => '#003b32',
        ]);

        User::create([
            'name' => $request->admin_name,
            'email' => $request->admin_email,
            'identifiant' => $request->admin_identifiant,
            'password' => Hash::make('password'),
            'role' => 'admin',
            'etablissement_id' => $etab->id,
            'is_active' => true,
        ]);

        return redirect()->route('superadmin.etablissements.index')->with('success', 'Établissement créé avec succès.');
    }
}
