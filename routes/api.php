<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ProfileClientController;
use App\Http\Controllers\MissionController;
use App\Http\Controllers\ProfileFreelance;



Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function(){

    Route::post('/logout', [AuthController::class, 'logout']);


    //les routes pour le client
    Route::middleware('client')->group(function(){
        Route::post('/profile', [ProfileClientController::class, 'store']);
        Route::put('/profile', [ProfileClientController::class, 'update']);
        Route::get('/profile', [ProfileClientController::class, 'show']);


        Route::post('/mission', [MissionController::class, 'store']);
        Route::get('/mission', [MissionController::class, 'index']);
        Route::get('/mission/{mission}', [MissionController::class, 'show']);
        Route::put('/mission/{mission}', [MissionController::class, 'update']);
    });



    // les routes pour le role freelance
     Route::middleware('freelance')->group(function(){
        Route::get('/mission', [MissionController::class, 'getAllMissionOuvert']);

        Route::post('/freelance', [ProfileFreelance::class, 'store']);
        Route::get('/freelance', [ProfileFreelance::class, 'show']);
    });
});


