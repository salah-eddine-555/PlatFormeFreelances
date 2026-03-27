<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Condidature;
use App\Models\Competance;
use App\Models\Technologie;
use App\Models\User;

class ProfileFreelance extends Model
{
    protected $table = 'profile_freelances';
    protected $fillable = ['Tarif', 'experience','portfolio', 'user_id'];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function competances() {
        return $this->belongsToMany(Competance::class, 'freelance_competances'); 
    }
    public function technologies() {
        return $this->belongsToMany(Technologie::class, 'freelance_technologies');
    }

    public function condidatures(){
        return $this->hasMany(Condidature::class);
    }
}
