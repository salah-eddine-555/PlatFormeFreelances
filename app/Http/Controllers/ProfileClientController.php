<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ServiceProfileClient;
use App\Http\Requests\ProfileClientRequest;
use Illuminate\Support\Facades\Auth;

class ProfileClientController extends Controller
{
    public function __construct(ServiceProfileClient $service){
        $this->service = $service;
    }

    public function store(ProfileClientRequest $request){

        $profile = $this->service->createProfile($request->validated());

        return response()->json([
            'success'=> true, 
            'message'=> 'le profile est cree avec success',
            'data'=> $profile
        ], 201);
    }

    public function update(ProfileClientRequest $request){

        $profile = Auth::user()->profileClient;

        if(!$profile){
            return response()->json([
                'success'=> false,
                'message'=> 'cette profile not found'
            ], 404);
        }
        $profile = $this->service->updateProfile($profile, $request->validated());

        return response()->json([
            'success'=> true, 
            'message'=> 'le profile est update avecc success',
            'data' => $profile
        ], 200);
    }

        public function show(){
            
        $user = Auth()->user();
            $profile = $this->service->profile($user);

            return response()->json([
                'success'=> true,
                'message'=> 'votre profile est ',
                'data'=> $profile
            ]);

            
        }
}
