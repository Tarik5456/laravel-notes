<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'description' => ['required', 'min:10'],
        ];
    }

    public function messages(): array
    {
        return [
            'description.required' => 'Напишіть текст нотатки',
            'description.min' => 'Нотатка має містити мінімум 10 символів',
                'description' => ['required', 'min:10'],
    'state' => ['sometimes', 'in:pending,done'],
        ];
    }
}
