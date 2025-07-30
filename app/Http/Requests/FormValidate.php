<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\EmailValidate;

class FormValidate extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name'=>'required|max:10|min:5',
            'last_name'=>'required|min:3|max:10',
            'username'=>'required|min:4|max:15',
            'email'=>['required', 'email'],
            'password'=>'required|confirmed',
            'profile_picture'=>'required|file|max:6048'
        ];
    }

    // public function messages(){
    //     return[
    //         'first_name.required'=>"username hal",
    //         'first_name.max'=>"user name thulo vayo 10 vhanda",
    //         'first_name.min'=>"user name sanno vayo",
    //         'email.email'=>"email hal k halya"
    // ];
    // }

    public function attributes(){
        return[
            'first_name'=>'phahilo name',
            'last_name'=>'last ko name',
            
            
    ];
    }

    protected function prepareForValidation():void
    {
        $this->merge([
            'first_name'=>strtoupper($this->first_name)
    ]);
    }
}
