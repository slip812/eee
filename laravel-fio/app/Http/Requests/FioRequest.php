<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'fio' => $this->isMethod('post')
                ? ['required', 'string', 'max:255']
                : ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'fio.required' => 'Поле fio обязательно для заполнения.',
            'fio.string' => 'Поле fio должно быть строкой.',
            'fio.max' => 'Поле fio не должно превышать 255 символов.',
        ];
    }
}
