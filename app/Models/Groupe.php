<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Groupe extends Model
{
    protected $fillable = ['nom', 'classe_id'];

    public function classe()
    {
        return $this->belongsTo(Classe::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
