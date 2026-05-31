<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLessonRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'title'=>'required|string|max:50',
            'description'=>'nullable|string|max:500',
            'pdf' => 'nullable|file|mimes:pdf|max:10240', // 10MB
            'video' => 'nullable|file|mimes:mp4,mov,avi|max:102400', // 100MB
            'course_id'=>'required|exists:courses,id'
        ];
    }
}
