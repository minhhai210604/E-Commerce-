<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class AddBlogRequest extends FormRequest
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
            'title'=>'required',
            'image'=>'image|mimes:jpeg,png,jpg,gif|max:2048',
            'description'=>'required',
            'content'=>'required'
        ];
    }
    public function messages(){
        return [
            'required'=>':attribute :Khong duoc de trong',
            'image'=>':attribute :Hinh anh upload len phai la hinh anh',
            'mimes'=>':attribute :Hinh anh upload len phai co dinh dang nhu sau: jpeg,png,jpg,gif',
            'image.max'=>':attribute :Hinh anh upload len vuot qua dinh luong cho phep'
        ];
    }
}
