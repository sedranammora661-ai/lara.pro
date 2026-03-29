<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePortfolioRequest extends FormRequest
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
            'title' =>['required','string','max:50'],
            'job_title' =>['nullable','string','max:55'],
            'bio' =>['nullable','string','max:150'],
            'phone' =>['nullable','string','max:50'],
            'linkedin' =>['nullable','url','max:55'],
            'website' =>['nullable','url','max:55'],
            'github' =>['nullable','url','max:55'],
            'location' =>['nullable','string','max:55'],
            'is_published' =>['nullable','boolean'],
        ];
    }
}
