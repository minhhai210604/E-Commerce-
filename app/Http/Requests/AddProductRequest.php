<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class AddProductRequest extends FormRequest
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
            'price'=>'required | numeric',
            'category_id'=>'required',
            'brand_id'=>'required',
            'is_sale'=>'required|boolean',
            'sale_price' => 'nullable|numeric|required_if:is_sale,1',
            'company_profile'=>'nullable',
            'images' => 'required',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:1024',
            'detail'=>'nullable',
        ];
    }
    public function messages(){
        return[
            'required'=>':attribute :khong duoc de trong',
            'numeric' => ':attribute phải là số',
            'images.*.image' => 'File phải là hình ảnh',
            'images.*.mimes' => 'Hình ảnh phải có định dạng: jpeg, png, jpg, gif',
            'images.*.max' => 'Hình ảnh vượt quá kích thước cho phép (2MB)',
            'sale_price.required_if' => 'Vui lòng nhập giá giảm khi có sale',
        ];
    }
}
