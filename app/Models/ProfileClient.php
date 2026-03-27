<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class ProfileClient extends Model
{
     protected $table = 'profile_clients';

      protected $fillable = [
        'entreprise',
        'description',
        'historique',
        'user_id',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

}
