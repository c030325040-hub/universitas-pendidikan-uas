<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'level' => ['required', 'in:S1,D3,S2,S3'],
            'total_semesters' => ['required', 'integer', 'min:1', 'max:14'],
            'total_courses' => ['required', 'integer', 'min:1', 'max:100'],
            'description' => ['nullable', 'string'],
        ];
    }
}
