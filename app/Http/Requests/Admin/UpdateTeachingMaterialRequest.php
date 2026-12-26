<?php

namespace App\Http\Requests\Admin;

use App\Models\TeachingMaterial;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTeachingMaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $material = $this->route('teachingMaterial');
        $id = $material instanceof TeachingMaterial ? $material->id : $material;

        return [
            'course_code' => ['required', 'string', 'max:20', Rule::unique('teaching_materials', 'course_code')->ignore($id)],
            'course_name' => ['required', 'string', 'max:255'],
            'level' => ['required', 'in:S1,D3,S2,S3'],
            'semester' => ['required', 'integer', 'min:1', 'max:8'],
            'lecturer' => ['required', 'string', 'max:255'],
            'file' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'status' => ['required', 'in:published,draft'],
            'description' => ['nullable', 'string'],
        ];
    }
}
