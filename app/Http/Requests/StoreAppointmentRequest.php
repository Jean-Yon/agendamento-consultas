<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'professional_id' => ['required', 'integer', 'exists:professionals,id'],
            'date'            => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'time'            => ['required', 'date_format:H:i'],
        ];
    }

    public function messages(): array
    {
        return [
            'professional_id.required' => 'O profissional é obrigatório.',
            'professional_id.exists'   => 'Profissional não encontrado.',
            'date.required'            => 'A data é obrigatória.',
            'date.date_format'         => 'A data deve estar no formato YYYY-MM-DD.',
            'date.after_or_equal'      => 'Não é permitido agendar em datas passadas.',
            'time.required'            => 'O horário é obrigatório.',
            'time.date_format'         => 'O horário deve estar no formato HH:MM.',
        ];
    }
}
