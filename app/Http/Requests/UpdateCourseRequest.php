<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCourseRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'name'=>'sometimes|required|string|between:2,455',
            'description'=>'nullable|string',
            'status'=>'sometimes|required|in:free,paid',
            'price'=>'required_if:status,paid|numeric|min:0',
            'thumbnail'=>'nullable|image|mimes:jpg,gif,jpeg,png,svg|max:20480',//20 MB
            'total_time'=>'nullable|between:1,100|',
            'category_id'=>'sometimes|required|exists:categories,id'
        ];
    }
}
