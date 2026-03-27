<?php

namespace App\Services;
use Illuminate\Support\Facades\Auth;
use App\Models\ProfileClient;


class ServiceProfileClient {

    public function createProfile(array $data){

        return ProfileClient::create([
            'user_id'=>Auth::id(),
            'entreprise'=> $data['entreprise'],
            'description'=> $data['description'],
            'historique' => $data['historique']?? null,

        ]);
    }

    public function updateProfile(ProfileClient $profile, $data){

        $profile->update($data);
        return $profile;
    }

    public function profile($user){

        if($user->role->role == 'client'){
            return $user->load('profileClient');
        }

        return null;
    }

}