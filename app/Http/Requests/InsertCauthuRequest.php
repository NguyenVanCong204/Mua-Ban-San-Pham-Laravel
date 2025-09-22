<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InsertCauthuRequest extends FormRequest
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
            'ten'=>'required|string|max:255',
            'tuoi'=>'required|integer|min:16|max:45',
            'quoctich'=>'required|string|max:100',
            'vitri'=>'required|string|max:50',
            'luong'=>'required|numeric|min:1000'    
        ];
    }

    public function messages()
    {
        return [
            'required'=>':attribute không được để trống',
            'string'=>':attribute phải là chuỗi ký tự',
            'min'=>':attribute không được nhỏ hơn :min',
            'max'=>':attribute không được lớn hơn :max',
            'integer'=>':attribute phải là số nguyên',
            'numeric'=>':attribute phải là số'
        ];
    }
    public function attributes()
    {
        return [
            'ten'      => 'Tên cầu thủ',
            'tuoi'     => 'Tuổi',
            'quoctich' => 'Quốc tịch',
            'vitri'    => 'Vị trí',
            'luong'    => 'Lương'
        ];
    }
}
