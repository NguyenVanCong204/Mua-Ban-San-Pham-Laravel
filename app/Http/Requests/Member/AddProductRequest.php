<?php

namespace App\Http\Requests\Member;

use Illuminate\Foundation\Http\FormRequest;

class AddProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'name'=>'required|string',
            'price'=>'required|numeric|min:0',
            'category_id'=>'required',
            'brand_id'=>'required',
            'discount'=>'nullable|numeric|min:0|max:100',
            'avatar.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'avatar'   => 'required|array|max:3',
            'company' => 'required|string'
        ];
    }
    public function messages()
    {
        return [
            'name.required'   => 'Tên sản phẩm không được bỏ trống',

            'price.required'  => 'Giá sản phẩm không được bỏ trống',
            'price.numeric'   => 'Giá sản phẩm phải là số',
            'price.min'       => 'Giá sản phẩm không được nhỏ hơn 0',

            'category.required' => 'Vui lòng chọn danh mục',
            'brand.required'    => 'Vui lòng chọn thương hiệu',

            'discount.numeric'=> 'Phần trăm giảm giá phải là số',
            'discount.min'    => 'Phần trăm giảm giá không được nhỏ hơn 0',
            'discount.max'    => 'Phần trăm giảm giá không được lớn hơn 100',

            'avatar.*.image'     => 'File phải là hình ảnh',
            'avatar.*.mimes'     => 'Ảnh phải có định dạng jpeg, png, jpg, gif',
            'avatar.*.max'       => 'Ảnh không được lớn hơn 2MB',
            'avatar.required'   => 'Vui lòng chọn ít nhất 1 ảnh sản phẩm',
            'avatar.array'      => 'Ảnh phải được upload dưới dạng mảng',
            'avatar.max'        => 'Chỉ được phép upload tối đa 3 ảnh',

            'company.required'     => 'Tên công ty không được bỏ trống',
        ];
    }
}
