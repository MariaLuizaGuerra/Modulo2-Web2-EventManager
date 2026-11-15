<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:120',
            'description' => 'required|string',
            'date' => 'required|date',
            'cover' => 'nullable|image|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'O campo :attribute é obrigatório.',
            'image' => 'A capa deve ser uma imagem.',
            'max' => 'O campo :attribute excede o tamanho máximo.',
            'date' => 'Informe uma data válida.',
        ];
    }
}
