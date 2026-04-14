<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Publication extends Model
{
    protected $fillable = ['etablissement_id', 'classe_id', 'groupe_id', 'is_published'];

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
