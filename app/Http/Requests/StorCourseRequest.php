<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorCourseRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'name'=>'required|string|between:2,455',
            'description'=>'nullable|string',
            'status'=>'required|in:free,paid',
            'price'=>'required_if:status,paid|numeric|min:0|max:9999.99',
            'thumbnail'=>'nullable|image|mimes:jpg,gif,jpeg,png,svg|max:20480',
            'total_time'=>'nullable|between:1,100|',
            'category_id'=>'required|exists:categories,id'
        ];
    }
}
