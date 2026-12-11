<?php

namespace App\Http\Requests;

use App\Models\CatalogItem;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CatalogItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Aceita "12,50" digitado no formulário. */
    protected function prepareForValidation(): void
    {
        if ($this->has('price')) {
            $this->merge(['price' => str_replace(',', '.', (string) $this->input('price'))]);
        }
    }

    public function rules(): array
    {
        return [
            'name'             => ['required', 'string', 'max:120'],
            'description'      => ['nullable', 'string', 'max:1000'],
            'type'             => ['required', Rule::in(array_keys(CatalogItem::TYPES))],
            'category'         => ['required', 'string', 'max:60'],
            'price'            => ['required', 'numeric', 'gt:0', 'max:99999999'],
            'status'           => ['required', Rule::in(array_keys(CatalogItem::STATUSES))],
            'duration_minutes' => ['nullable', 'required_if:type,servico', 'integer', 'min:5', 'max:1440'],
            'stock'            => ['nullable', 'required_if:type,produto', 'integer', 'min:0', 'max:1000000'],
        ];
    }

    public function messages(): array
    {
        return [
            'price.gt'                     => 'O preço deve ser um valor positivo.',
            'duration_minutes.required_if' => 'Informe a duração estimada (obrigatória para serviços).',
            'stock.required_if'            => 'Informe a quantidade em estoque (obrigatória para produtos).',
        ];
    }
}
