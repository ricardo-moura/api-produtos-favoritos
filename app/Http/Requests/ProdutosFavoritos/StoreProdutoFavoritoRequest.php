<?php

namespace App\Http\Requests\ProdutosFavoritos;

use Illuminate\Foundation\Http\FormRequest;

class StoreProdutoFavoritoRequest extends FormRequest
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
        return [
            'produto_id' => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'produto_id.required' => 'O ID do produto é obrigatório',
            'produto_id.integer' => 'O ID do produto deve ser um número inteiro',
            'produto_id.min' => 'O ID do produto deve ser maior que zero',
        ];
    }
}

