<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreH5PContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'action' => ['required', 'string'],
            'library' => ['required', 'string'],
            'parameters' => ['required', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'título',
            'library' => 'biblioteca',
            'parameters' => 'parâmetros',
        ];
    }
}
