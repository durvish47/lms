<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreModuleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'chapter_id' => ['required', 'exists:chapters,id'],
            'title' => ['required', 'max:255'],
            'content' => ['nullable'],
            'content_url' => ['nullable'],
            'content_type' => ['required'],
            'sort_order' => ['nullable', 'integer'],
        ];
    }
}