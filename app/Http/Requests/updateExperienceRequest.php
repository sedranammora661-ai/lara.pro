<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class updateExperienceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'job_title' => ['required', 'string', 'max:55'],
            'company_name' => ['required', 'string', 'max:55'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string','min:20'],
            'is_active' => ['nullable', 'boolean'],
            'is_current' => ['nullable', 'boolean'],

        ];
    }
}
