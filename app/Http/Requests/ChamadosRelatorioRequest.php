<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChamadosRelatorioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // já protegido por middleware/role
    }

    public function rules(): array
    {
        return [
            'month_year'   => ['nullable', 'regex:/^(0[1-9]|1[0-2])\/\d{4}$/'], // mm/YYYY
            'date_single'  => ['nullable', 'date'],
            'date_from'    => ['nullable', 'date'],
            'date_to'      => ['nullable', 'date', 'after_or_equal:date_from'],
            'solicitante_nome' => ['nullable', 'string', 'max:255'],
            'leito_unidade'    => ['nullable', 'string', 'max:255'],
            'prioridade'       => ['nullable', 'string', 'max:50'],
            'status'           => ['nullable', 'string', 'max:50'],
            'sort'             => ['nullable', 'in:id,prontuario,setor,prioridade,status,data_inicio,data_fim'],
            'dir'              => ['nullable', 'in:asc,desc'],
            'per_page'         => ['nullable', 'integer', 'between:5,200'],
        ];
    }

    public function messages(): array
    {
        return [
            'month_year.regex' => 'Informe o mês/ano no formato mm/aaaa (ex.: 05/2025).',
        ];
    }
}
