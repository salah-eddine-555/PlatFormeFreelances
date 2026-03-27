<?php
namespace App\Services;
use Illuminate\Support\Facades\Auth;
use App\Models\ProfileFreelance;
use App\Models\User;

class ServiceProfileFreelance {

        public function create(array $data):ProfileFreelance {
            
            $freelance = ProfileFreelance::create([
                'user_id'=> Auth::id(),
                'Tarif'=> $data['tarif'],
                'experience' => $data['experience'],
                'portfolio' => $data['portfolio'] ?? null,
                'disponibilite' => $data['disponibilite'] ?? false,
            ]);

            if(!empty($data['competances'])){
                $freelance->competances()->sync($data['competances']);
            }
        if(!empty($data['technologies'])){
                $freelance->technologies()->sync($data['technologies']);
        }
        
        return $freelance->load('competances', 'technologies');
        }

    public function getFreelance(User $user){

        if($user->role->role == 'freelance'){
            return $user->load('profileFreelance');
        }
        return null;
    }

}