<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCenarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('cenario')?->id ?? $this->cenario?->id;

        return [
            'nome'      => ['required', 'string', 'max:255', Rule::unique('cenarios', 'nome')->ignore($id)],
            'versao'    => ['nullable', 'string', 'max:50'],
            'descricao' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
