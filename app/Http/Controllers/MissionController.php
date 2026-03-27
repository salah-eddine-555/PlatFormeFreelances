<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\MissionFormRequest;
use App\Models\Mission;

use App\Services\ServiceMission;

class MissionController extends Controller
{

    public function __construct(ServiceMission $service){
        $this->service = $service;
    }

    public function getAllMissionOuvert(){

        $missions = $this->service->getAll();

        return response()->json([
            'success'=> true,
            'message'=> 'les mission disponibles',
            'data'=> $missions
        ]);
    }
    public function index(){
        $missions = $this->service->GetMissionsClient();

        return response()->json([
            'success'=> true,
            'message'=> 'votre mission a recupere avec success',
            'data' => $missions
        ]);
    }

    public function show(Mission $mission){

        $mission = $this->service->getMission($mission);
        
        return response()->json([
            'success'=> true,
            'message'=> 'le details de ce mission est recupere',
            'data'=> $mission,
        ]);
    }

    
    public function store(MissionFormRequest $request){

       $mission = $this->service->create($request->validated()); 

       return response()->json([
            'success'=> true,
            'message'=>  'mission est cree avec success',
            'data' => $mission,
       ]);
    }

    public function update(MissionFormRequest $request,Mission $mission){

        $this->service->UpdateMission($request->validated(), $mission);

        return response()->json([
            'success'=> true,
            'message'=> 'cette mission est modifiee avec success',
        ], 200);

    }

    
}
