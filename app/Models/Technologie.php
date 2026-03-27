<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ProfileFreelance;
class Technologie extends Model
{
    protected $fillable = ['name'];


    public function freelances(){
        return $this->belongsToMany(ProfileFreelance::class, 'freelance_technologies');
    }
}
