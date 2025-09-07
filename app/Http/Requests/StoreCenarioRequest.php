<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCenarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Já há middleware de auth/role nas rotas admin.
        return true;
    }

    public function rules(): array
    {
        return [
            'nome'      => ['required', 'string', 'max:255', 'unique:cenarios,nome'],
            'versao'    => ['nullable', 'string', 'max:50'],
            'descricao' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
