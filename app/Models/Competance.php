<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Competance extends Model
{
    protected $fillable = ['name'];

    public function freelances(){
        return $this->belongsToMany(ProfileFreelance::class, 'freelance_competances');
    }
}
