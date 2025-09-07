<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInsumoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cenario_id'      => ['required','integer','exists:cenarios,id'],
            'nome'            => ['required','string','max:255'],
            'tipo'            => ['nullable','string','max:100'],
            'unidade_medida'  => ['nullable','string','max:50'],
            'custo_unitario'  => ['nullable','numeric','min:0'],
            'fornecedor_id'   => ['nullable','integer','exists:fornecedores,id'],
        ];
    }
}
