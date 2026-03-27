<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ProfileFreelanceFormRequest extends FormRequest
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
            'tarif' => 'required|string|max:255',
            'experience' => 'required|integer|min:0',
            'portfolio' => 'nullable|string|max:255',
            'disponibilite' => 'sometimes|boolean',
            'technologies' => 'sometimes|array',
            'technologies.*' => 'exists:technologies,id',
            'competances' => 'sometimes|array',
            'competances.*' => 'exists:competances,id',
        ];
    }
    public function message(){

    return [
        'Tarif.required'=> 'le tarif est oblegatoire',
        'experience.required' => 'l experience est oblegatoire',
    ];
        
        
    }

    public function vaildeValidation(Validator $validator){

        $errors = $validator->errors();

        $response = response()->json([
            'success'=> false,
            'message' => 'erreur de validation',
            'errror' => $errors->messages(),
        ], 422);
        throw new HttpResponseException($response);
    }
}
