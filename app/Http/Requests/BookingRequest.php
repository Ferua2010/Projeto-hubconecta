<?php

namespace App\Http\Requests;

use App\Models\Booking;
use App\Models\CatalogItem;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Usado pela Web e pela API: valida formato, data retroativa,
 * conflito de horário na sala e estoque dos produtos.
 */
class BookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'member_id'  => ['required', 'integer', Rule::exists('members', 'id')],
            'room_id'    => ['required', 'integer', Rule::exists('rooms', 'id')->where('active', true)],
            'date'       => ['required', 'date_format:Y-m-d'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time'   => ['required', 'date_format:H:i', 'after:start_time'],
            'status'     => ['nullable', Rule::in(array_keys(Booking::STATUSES))],
            'notes'      => ['nullable', 'string', 'max:500'],
            'items'                   => ['nullable', 'array'],
            'items.*.catalog_item_id' => ['required', 'integer', Rule::exists('catalog_items', 'id')->where('status', 'ativo')],
            'items.*.quantity'        => ['required', 'integer', 'min:0', 'max:99'],
        ];
    }

    public function messages(): array
    {
        return [
            'end_time.after'                  => 'O horário de término deve ser posterior ao horário de início.',
            'items.*.catalog_item_id.exists'  => 'Um dos itens selecionados não existe ou está inativo.',
            'items.*.quantity.integer'        => 'A quantidade dos itens deve ser um número inteiro.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if ($v->errors()->isNotEmpty()) {
                return; // só aplica regras de negócio se o formato estiver correto
            }

            /** @var Booking|null $atual */
            $atual = $this->route('booking');
            $service = app(BookingService::class);

            // 1) Bloqueio de data/horário retroativo (na edição, só se mudou data/hora)
            $inicio = Carbon::createFromFormat('Y-m-d H:i', $this->input('date').' '.$this->input('start_time'));
            $mudou = ! $atual
                || $atual->date->toDateString() !== $this->input('date')
                || $atual->inicio !== $this->input('start_time');
            if ($mudou && $inicio->isPast()) {
                $v->errors()->add('date', 'Não é permitido agendar em data ou horário que já passou.');
            }

            // 2) Conflito de horário na mesma sala
            if ($service->hasConflict(
                (int) $this->input('room_id'), $this->input('date'),
                $this->input('start_time'), $this->input('end_time'), $atual?->id
            )) {
                $v->errors()->add('start_time', 'Conflito: esta sala já está reservada em parte desse horário.');
            }

            // 3) Estoque dos produtos
            foreach ($this->input('items', []) as $linha) {
                $item = CatalogItem::find($linha['catalog_item_id'] ?? null);
                if ($item && $item->type === 'produto' && $item->stock !== null
                    && (int) ($linha['quantity'] ?? 0) > $item->stock) {
                    $v->errors()->add('items', "Estoque insuficiente para \"{$item->name}\" (disponível: {$item->stock}).");
                }
            }
        });
    }
}
