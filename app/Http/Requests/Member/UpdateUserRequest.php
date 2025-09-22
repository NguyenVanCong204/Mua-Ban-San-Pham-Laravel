<?php

namespace App\Http\Requests\Member;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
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
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:1024',
            'address' => 'required|string',
            'phone' => ['required', 'regex:/^0[0-9]{9}$/'],
            'country' => 'required',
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
            'regex' => 'Số điện thoại không hợp lệ. Vui lòng nhập 10 số và bắt đầu bằng 0.',
        ];
    }
    public function attributes()
    {
        return [
            'name'      => 'Name',
            'email'     => 'Email',
            'avatar' => 'Avatar',
            'address' => 'Address',
            'phone' => 'Phone',
            'country' => 'Country',
        ];
    }
}
