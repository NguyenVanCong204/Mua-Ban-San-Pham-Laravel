<?php

namespace App\Http\Requests\Member;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
            'password'=>'required|string',
            'phone'=>'required|string',
            'id_country'=>'required',
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:1024',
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
            'exists'=> 'Giá trị không hợp lệ.'
        ];
    }
    public function attributes()
    {
        return [
            'name'=>'Name',
            'email'=>'Email',
            'password'=>'Password',
            'phone'=>'Phone',
            'id_country'=>'Country',
            'avatar' => 'Avatar',
            'address' => 'Address'
        ];
    }
}
