<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class InsertBlogsRequest extends FormRequest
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
            'title'=>'required|string',
            'description'=>'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:1024',
            'content' => 'required|string'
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
            'title'=> 'Title',
            'description'=> 'Description',
            'image'=> 'Image',
            'content'=> 'Content',
        ];
    }
}
