<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class AddUserRequest extends FormRequest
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
        if (auth()->check()) {
        return [];
    }
        return [
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required',
            'phone'=>'required',
            'address'=>'required',
            'id_country'=>'required',
            'avatar'=>'image|mimes:jpeg,png,jpg,gif|max:2048'
        ];
    }
    public function messages(){
        return[
            'required'=>':attribute :Khong duoc bo trong',
            'email.email'=>':attribute :sai dinh dang',
            'email.unique'=>':attribute :da bi trung',
            'avatar'=>':attribute :Tep up len phai la hinh anh',
            'mimes'=>':attribute :Hinh anh phai dung cac dinh dang sau: jpeg,png,jpg,gif',
            'max'=>':attribute :Hinh anh ko duoc vuot qua :max' 
        ];
    }
}
