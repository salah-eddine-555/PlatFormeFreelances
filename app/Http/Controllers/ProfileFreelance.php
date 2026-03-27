<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ProfileFreelanceFormRequest;
use App\Services\ServiceProfileFreelance;

class ProfileFreelance extends Controller
{
    public function __construct(ServiceProfileFreelance $service){
        $this->service = $service;
    }
    
    public function store(ProfileFreelanceFormRequest $request){

        $freelance = $this->service->create($request->validated());

        return response()->json([
            'success'=> true,
            'message'=> 'les donner de votre profile est ajouter',
            'data'=> $freelance
        ]);
    }

    public function show(){
        $user = Auth()->user();

        $freelance = $this->service->getFreelance($user);

         if ($freelance === null) {
                return response()->json([
                    'success' => false,
                    'message' => 'ce freelance not found pour ce profile'
                ], 404);
        }

        return response()->json([
            'success'=> true,
            'message'=> 'le profile de votre role freealance est recupere',
            'data'=> $freelance
        ]);
    }
}
