<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Jogo;

class UpdateJogoRequest extends FormRequest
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
        // Se estiver usando route model binding: /jogos/{jogo}
        $jogo = $this->route('jogo'); // pode vir como id ou como modelo

        $jogoId = is_object($jogo) ? $jogo->id : $jogo;

        return [
            'nome' => [
                'bail', 'required', 'string', 'max:255',
                Rule::unique('jogos', 'nome')->ignore($this->jogo, 'id'),
            ],
            'status' => [
                'bail', 'required', 'in:ativo,inativo',
            ],
            'cenario_id' => [
                'bail', 'required', 'integer', 'exists:cenarios,id',
            ],
        ];
    }
}
