<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LibroRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $isMethodPut = $this->isMethod('put') || $this->isMethod('patch');

        return [
            'titulo' => $isMethodPut ? 'sometimes|required|string|max:255' : 'required|string|max:255',
            'autor' => $isMethodPut ? 'sometimes|required|string|max:255' : 'required|string|max:255',
            'descripcion' => $isMethodPut ? 'sometimes|required|string' : 'required|string',
            'anio' => $isMethodPut ? 'sometimes|required|integer|min:0' : 'required|integer|min:0',
            'genero' => $isMethodPut ? 'sometimes|required|string|max:255' : 'required|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'titulo.required' => 'El título es obligatorio.',
            'autor.required' => 'El autor es obligatorio.',
            'descripcion.required' => 'La descripción es obligatoria.',
            'anio.required' => 'El año de publicación es obligatorio.',
            'anio.integer' => 'El año de publicación debe ser un número entero.',
            'anio.min' => 'El año de publicación no puede ser negativo.',
            'genero.required' => 'El género es obligatorio.',
        ];
    }
}
