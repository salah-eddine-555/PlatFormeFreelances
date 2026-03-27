<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class MissionFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
        'titre' => 'required|string|max:255',
        'description' => 'required|string',
        'budget' => 'required|string|max:100',
        'duree' => 'required|string|max:50',   
        'technologie' => 'required|string|max:255',
        'type' => 'required|in:web,mobile,desktop',
        'statut' => 'sometimes|in:ouverte,en cour,terminee,annulee',
        'categorie_id' => 'required|exists:categories,id',
    ];
    }

       public function failedValidation(Validator $validator)
    {
        $errors = $validator->errors();
        $response = response()->json([
            "success"=>false,
            'message' => 'Erreur de validation',
            'error' => $errors->messages(),
        ], 422);
        
        throw new HttpResponseException($response);
    }
}
