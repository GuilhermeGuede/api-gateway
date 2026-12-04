<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class CriarPagamentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome_cliente' => ['required', 'string', 'max:255'],
            'email_cliente' => ['required', 'email', 'max:255'],
            'valor' => ['required', 'numeric', 'gt:0', 'decimal:0,2'],
            'moeda' => ['required', 'string', 'size:3', 'in:BRL'],
            'metodo_pagamento' => ['required', 'string', 'in:pix'],
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'message' => 'Os dados informados são inválidos.',
            'errors' => $validator->errors(),
        ], 422));
    }
}
