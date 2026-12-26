<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreTeachingMaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'course_code' => ['required', 'string', 'max:20', 'unique:teaching_materials,course_code'],
            'course_name' => ['required', 'string', 'max:255'],
            'level' => ['required', 'in:S1,D3,S2,S3'],
            'semester' => ['required', 'integer', 'min:1', 'max:8'],
            'lecturer' => ['required', 'string', 'max:255'],
            'file' => ['required', 'file', 'mimes:pdf', 'max:10240'],
            'status' => ['required', 'in:published,draft'],
            'description' => ['nullable', 'string'],
        ];
    }
}
