<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTopicRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'max:255'],
            'description' => ['nullable'],
            'organization_id' => ['nullable', 'exists:organizations,id'],
            'final_assessment_quiz_id' => ['nullable', 'exists:quizzes,id'],
        ];
    }
}
