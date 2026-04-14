<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatChannel extends Model
{
    protected $fillable = ['name', 'type', 'etablissement_id', 'classe_id', 'groupe_id'];

    public function messages()
    {
        return $this->hasMany(ChatMessage::class);
    }

    public function etablissement()
    {
        return $this->belongsTo(Etablissement::class);
    }

    public function classe()
    {
        return $this->belongsTo(Classe::class);
    }

    public function groupe()
    {
        return $this->belongsTo(Groupe::class);
    }
}
