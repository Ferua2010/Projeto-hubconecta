<?php

return [
    'required'    => 'O campo :attribute é obrigatório.',
    'required_if' => 'O campo :attribute é obrigatório para o tipo selecionado.',
    'email'       => 'Informe um :attribute válido.',
    'unique'      => 'Este :attribute já está cadastrado.',
    'exists'      => 'O valor selecionado em :attribute é inválido.',
    'in'          => 'O valor selecionado em :attribute é inválido.',
    'integer'     => 'O campo :attribute deve ser um número inteiro.',
    'numeric'     => 'O campo :attribute deve ser um número.',
    'date'        => 'O campo :attribute não é uma data válida.',
    'date_format' => 'O campo :attribute deve estar no formato :format.',
    'after'       => 'O campo :attribute deve ser posterior a :date.',
    'regex'       => 'O formato do campo :attribute é inválido.',
    'array'       => 'O campo :attribute deve ser uma lista.',
    'gt'          => ['numeric' => 'O campo :attribute deve ser maior que :value.'],
    'min'         => [
        'numeric' => 'O campo :attribute deve ser no mínimo :min.',
        'string'  => 'O campo :attribute deve ter no mínimo :min caracteres.',
    ],
    'max'         => [
        'numeric' => 'O campo :attribute deve ser no máximo :max.',
        'string'  => 'O campo :attribute deve ter no máximo :max caracteres.',
    ],
    'attributes'  => [
        'name' => 'nome / razão social', 'cpf_cnpj' => 'CPF/CNPJ', 'email' => 'e-mail',
        'phone' => 'telefone', 'plan' => 'plano', 'type' => 'tipo', 'category' => 'categoria',
        'price' => 'preço', 'status' => 'status', 'duration_minutes' => 'duração estimada',
        'stock' => 'estoque', 'description' => 'descrição', 'member_id' => 'membro',
        'room_id' => 'sala', 'date' => 'data', 'start_time' => 'horário de início',
        'end_time' => 'horário de término', 'password' => 'senha', 'quantity' => 'quantidade',
        'items' => 'itens', 'notes' => 'observações',
    ],
];
