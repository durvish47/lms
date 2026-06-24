<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreQuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'max:255'
            ],

            'description' => [
                'nullable',
                'string'
            ],

            'topic_id' => [
                'nullable',
                'exists:topics,id'
            ],

            'chapter_id' => [
                'nullable',
                'exists:chapters,id'
            ],

            'time_limit_minutes' => [
                'required',
                'integer',
                'min:0'
            ],

            'passing_percentage' => [
                'required',
                'integer',
                'min:0',
                'max:100'
            ],

            'max_attempts' => [
                'required',
                'integer',
                'min:1'
            ],
        ];
    }
}