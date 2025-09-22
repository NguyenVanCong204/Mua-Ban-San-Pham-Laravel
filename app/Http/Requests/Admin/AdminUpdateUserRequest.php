<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class AdminUpdateUserRequest extends FormRequest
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
            'email'=>'required|string',
            'phone'=>'required|string',
            'id_country'=>'required|string',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:1024',
            'address' => 'required|string'
        ];
    }
    public function messages()
    {
        return [
            'required'=>':attribute không được để trống',
            'string'=>':attribute phải là chuỗi ký tự',
            'image' => 'Avatar phải là một hình ảnh.',
            'mimes' => 'Avatar chỉ chấp nhận định dạng: jpeg, png, jpg, gif.',
            'max'   => 'Avatar phải nhỏ hơn 1MB.',
        ];
    }
    public function attributes()
    {
        return [
            'name'      => 'Name',
            'email'     => 'Email',
            'avatar' => 'Avatar',
            'phone'=>'Phone',
            'id_country'=>'Country',
            'address' => 'Address'
        ];
    }
}
