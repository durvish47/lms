<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'question_text' => ['required'],
            'question_type' => ['required'],
            'marks' => ['required', 'integer'],
            'difficulty_level' => ['required', 'integer'],
            'skills' => ['required', 'array'],
        ];
    }
}