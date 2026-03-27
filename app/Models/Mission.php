<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Condidature;

class Mission extends Model
{
   protected $fillable = [
    'titre',
    'description',
    'budget',
    'duree',
    'technologie',
    'type',
    'statut',
    'profile_client_id',
    'categorie_id',
];

    public function condidatures(){
        return $this->hasMany(Condidature::class);
    }

    public function categorie(){
        return $this->belongsTo(Categorie::class);
    }
}
