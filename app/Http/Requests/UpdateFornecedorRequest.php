<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFornecedorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('fornecedor')?->id ?? $this->fornecedor?->id;

        return [
            'nome' => ['required','string','max:255', Rule::unique('fornecedores', 'nome')->ignore($id)],
        ];
    }
}
