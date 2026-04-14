<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Club extends Model
{
    protected $fillable = ['name', 'description', 'etablissement_id', 'creator_id'];

    public function etablissement()
    {
        return $this->belongsTo(Etablissement::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function members()
    {
        return $this->belongsToMany(User::class, 'club_members')->withPivot('role');
    }
}
