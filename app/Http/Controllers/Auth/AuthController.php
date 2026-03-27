<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Requests\RegisterFormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\User;

class AuthController extends Controller
{


    public function register(RegisterFormRequest $request){

        $validate = $request->validated();

        $validate['password'] = Hash::make($validate['password']);

        $user = User::create($validate);
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success'=> true,
            'message'=> 'le utilisateur enregistree avec succese',
            'data'=> [
                'firstname'=> $user->firstname,
                'lastname'=> $user->lastname,
                'email'=> $user->email
            ],
            'token'=> $token
        ], 201);
    }

    public function login(Request $request){
        $validated = $request->validate([
            'email'=> "required|string|exists:users,email",
            'password'=> "required|string|min:6",
        ]);
        
        if(!Auth::attempt(["email"=> $validated['email'], "password"=>$validated['password']])){
            return response()->json([
                'success'=> false,
                'message'=> 'Identifiants incorrects',
            ]);
        }

        $user = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success'=> true,
            'message'=> 'connexion est reussie',
            'data'=> [
                'firstname'=> $user->firstname,
                'email'=> $user->email,
            ],
            'token'=> $token    
        ]);
    }

    
    public function logout(){

        $user = Auth::user();

        if(!$user){
            return response()->json([
                'success'=>false,
                'message'=> 'Utilisateur non authentife',
            ], 401);
        }
        $user->currentAccessToken()->delete();

        return response()->json([
            'success'=> true,
            'message'=> "deconnexion avec reussie ",
        ]);
    }
}
