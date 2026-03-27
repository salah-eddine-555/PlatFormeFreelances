<?php

namespace App\Services;
use App\Models\Mission;
use Illuminate\Support\Facades\Auth;


class ServiceMission {


    public function GetMissionsClient(){

        $missions = Mission::where('profile_client_id', Auth::user()->profileClient->id)->get();

        return $missions;
    }

    public function getAll(){
        return Mission::where('statut', 'ouvert')->get();
        
    }
    public function getMission($mission){
        
        return Mission::where('id', $mission->id)->first();
    }

    public function create($data){
        
        return Mission::create([
            'titre'=> $data['titre'],
            'description'=> $data['description'],
            'budget'=> $data['budget'],
            'duree'=> $data['duree'],
            'technologie'=> $data['technologie'],
            'type'=> $data['type'],
            'profile_client_id'=> Auth::user()->profileClient->id,
            'categorie_id' => $data['categorie_id'] 
        ]);
    }
    
    public function UpdateMission(array $data, $mission){

        if($mission->profile_client_id !== Auth::user()->profileClient->id){
           abort(403, 'Tu n est pas le droit de modifer ce mission');
        }
        $mission->update($data);
        return $mission;
    }
}