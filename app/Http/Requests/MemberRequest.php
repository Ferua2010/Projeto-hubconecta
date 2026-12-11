<?php

namespace App\Http\Requests;

use App\Models\Member;
use App\Rules\CpfCnpj;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Guarda apenas os dígitos do CPF/CNPJ (a máscara é só visual). */
    protected function prepareForValidation(): void
    {
        if ($this->has('cpf_cnpj')) {
            $this->merge(['cpf_cnpj' => preg_replace('/\D/', '', (string) $this->input('cpf_cnpj'))]);
        }
    }

    public function rules(): array
    {
        $member = $this->route('member');

        return [
            'name'     => ['required', 'string', 'min:3', 'max:255'],
            'cpf_cnpj' => ['required', new CpfCnpj, Rule::unique('members', 'cpf_cnpj')->ignore($member)],
            'email'    => ['required', 'email', 'max:255', Rule::unique('members', 'email')->ignore($member)],
            'phone'    => ['required', 'regex:/^\(?\d{2}\)?\s?9?\d{4}-?\d{4}$/'],
            'plan'     => ['required', Rule::in(array_keys(Member::PLANS))],
        ];
    }

    public function messages(): array
    {
        return [
            'cpf_cnpj.unique' => 'Já existe um membro cadastrado com este CPF/CNPJ.',
            'email.unique'    => 'Já existe um membro cadastrado com este e-mail.',
            'phone.regex'     => 'Informe o telefone no formato (11) 91234-5678.',
        ];
    }
}
