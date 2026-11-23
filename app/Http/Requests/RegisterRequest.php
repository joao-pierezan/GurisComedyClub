<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Só os campos que o visitante pode preencher no cadastro público.
     * tipo_perfil, status_mensalidade, plano_id e biometria NÃO entram aqui de propósito.
     */
    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:150'],
            'data_nascimento' => ['required', 'date_format:Y-m-d', 'before:today'],
            'numero_identificacao' => ['required', 'string', 'max:30', 'unique:usuarios,numero_identificacao'],
            'endereco' => ['required', 'string', 'max:255'],
            'telefone' => ['required', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:150', 'unique:usuarios,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nome' => 'nome',
            'data_nascimento' => 'data de nascimento',
            'numero_identificacao' => 'número de identificação',
            'endereco' => 'endereço',
            'telefone' => 'telefone',
            'email' => 'e-mail',
            'password' => 'senha',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'O campo :attribute é obrigatório.',
            'max' => 'O campo :attribute deve ter no máximo :max caracteres.',
            'min' => 'A :attribute deve ter no mínimo :min caracteres.',
            'email' => 'Informe um e-mail válido.',
            'unique' => 'Este :attribute já está cadastrado.',
            'confirmed' => 'A confirmação da senha não confere.',
            'date_format' => 'Informe a data de nascimento em um formato válido.',
            'before' => 'A data de nascimento deve ser anterior a hoje.',
        ];
    }
}
