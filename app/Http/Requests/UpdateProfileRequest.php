<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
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
            'name'=>'required|max:191',
            'email'=>'required|email|unique:users,email,'. auth()->id(),
            'password'=>'nullable',
            'phone'=>'nullable',
            'address'=>'nullable',
            'avatar'=>'image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }
    public function messages(){
        return[
            'required'=>':attribute :khong duoc de trong',
            'max'=>':attribute :khong duoc qua :max ki tu',
            'email.email'=>':attribute :emai sai dinh dang',
            'email.unique'=>':attribute :email da ton tai',
            'avatar'=>':attribute :Hinh anh up load len phai la hinh anh',
            'mimes'=>':attribute: :Hinh anh upload len phai dinh dang nhu sau: jpeg,png,jpg,gig',
            'avatar.max'=>':attribute :Hinh anh upload len vuot qua kich thuoc cho phep :max'
        ];
    }
}
