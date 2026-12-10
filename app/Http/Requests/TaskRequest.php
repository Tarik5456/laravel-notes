<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|min:3',
            'status' => 'required|in:new,done',
            'due_date' => 'nullable|date',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Введіть назву завдання',
            'title.min' => 'Назва має бути не коротшою за 3 символи',
            'due_date.date' => 'Вкажіть правильну дату',
        ];
    }
}
