<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    protected $fillable = ['user_id', 'matiere_id', 'import_session_id', 'valeur', 'moyenne_classe', 'statut', 'is_new'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function matiere()
    {
        return $this->belongsTo(Matiere::class);
    }

    public function importSession()
    {
        return $this->belongsTo(ImportSession::class);
    }
}
