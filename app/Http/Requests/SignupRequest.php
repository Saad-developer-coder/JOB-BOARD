<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SignupRequest extends FormRequest
{
  
        public function rules(): array
    {
        return [
            'name' => 'bail|required|string',
            'email' => 'bail|required|string|unique:users',
            'password'=> 'bail|required|string|min:8|confirmed', // Ensure password is at least 8 characters long
            //
        ];
    }
}
