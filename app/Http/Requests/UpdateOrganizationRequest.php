<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrganizationRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'max:255'],
            'slug' => [
                'required',
                Rule::unique('organizations', 'slug')
                    ->ignore($this->route('organization')),
            ],
            'email' => ['nullable', 'email'],
            'phone' => ['nullable'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ];
    }
}
