<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'event_id' => ['required', $this->isMethod('post') ? 'exists:events,id,deleted_at,NULL' : 'exists:events,id'],
            'title' => 'required|string|max:150',
            'abstract' => 'required|string',
            'file' => [$this->isMethod('post') ? 'required' : 'nullable', 'mimes:pdf', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'O campo :attribute é obrigatório.',
            'mimes' => 'O arquivo deve ser um PDF.',
            'max' => 'O campo :attribute excede o tamanho máximo.',
            'exists' => 'Evento inválido.',
        ];
    }
}
