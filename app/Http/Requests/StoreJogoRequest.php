<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Jogo;
use Illuminate\Validation\Rule;

class StoreJogoRequest extends FormRequest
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
            'nome' => [
                  'bail',
                'required',
                'string',
                'max:255',
                'unique:jogos,nome', // Nome deve ser único na tabela jogos
            ],
            'status' => [
                  'bail',
                'required',
                'in:ativo,inativo',
            ],
            'cenario_id' => [
                  'bail',
                'required',
                'integer',
                'exists:cenarios,id', // Deve existir na tabela cenarios
            ],
        ];
    }
}
