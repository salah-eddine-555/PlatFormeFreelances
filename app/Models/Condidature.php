<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Condidature extends Model
{
    protected $fillable = ['lettre_moti','tarif','statut','mission_id',
    'profile_freelance_id'];


    
     public function mission()
    {
        return $this->belongsTo(Mission::class);
    }

    
    public function profileFreelance()
    {
        return $this->belongsTo(ProfileFreelance::class);
    }
}
