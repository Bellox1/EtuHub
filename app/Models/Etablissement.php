<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etablissement extends Model
{
    protected $fillable = ['nom', 'logo', 'couleur_primaire', 'couleur_secondaire', 'couleur_tertiaire'];

    public function classes()
    {
        return $this->hasMany(Classe::class);
    }

    public function importSessions()
    {
        return $this->hasMany(ImportSession::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
