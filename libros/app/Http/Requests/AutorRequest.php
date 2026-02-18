<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AutorRequest extends FormRequest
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
        $isUpdate = $this->isMethod('put') || $this->isMethod('patch');
        return [
            'nombre' => $isUpdate ? 'sometimes|required|string|max:255' : 'required|string|max:255',
            'apellido' => $isUpdate ? 'sometimes|required|string|max:255' : 'required|string|max:255',
            'cod_libro' => $isUpdate ? 'sometimes|integer|exists:libros,cod_libro' : 'required|integer|exists:libros,cod_libro',
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre del autor es obligatorio.',
            'nombre.string' => 'El nombre del autor debe ser una cadena de texto.',
            'nombre.max' => 'El nombre del autor no puede exceder los 255 caracteres.',
            'apellido.required' => 'El apellido del autor es obligatorio.',
            'apellido.string' => 'El apellido del autor debe ser una cadena de texto.',
            'apellido.max' => 'El apellido del autor no puede exceder los 255 caracteres.',
            'cod_libro.required' => 'El código del libro es obligatorio.',
            'cod_libro.integer' => 'El código del libro debe ser un número entero.',
            'cod_libro.exists' => 'El código del libro proporcionado no existe en la base de datos.',
        ];
    }
}
