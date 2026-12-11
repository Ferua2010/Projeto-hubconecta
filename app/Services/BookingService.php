<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\CatalogItem;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Regras de negócio do agendamento (conflito de horário, total e persistência).
 */
class BookingService
{
    /**
     * Existe reserva ativa (não cancelada) na mesma sala/data com horário sobreposto?
     * Sobreposição: inicio_existente < fim_novo  E  fim_existente > inicio_novo.
     * (Reservas "encostadas", ex.: 10:00-11:00 e 11:00-12:00, são permitidas.)
     */
    public function hasConflict(int $roomId, string $date, string $start, string $end, ?int $ignoreId = null): bool
    {
        return Booking::query()
            ->where('room_id', $roomId)
            ->whereDate('date', $date)
            ->where('status', '!=', 'cancelado')
            ->where('start_time', '<', $end)
            ->where('end_time', '>', $start)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists();
    }

    /** Valor da sala (horas x preço/hora) + itens extras (qtd x preço). */
    public function calculateTotal(Room $room, string $start, string $end, array $items): float
    {
        $ini = Carbon::createFromFormat('H:i', substr($start, 0, 5));
        $fim = Carbon::createFromFormat('H:i', substr($end, 0, 5));
        $minutos = abs($ini->diffInMinutes($fim));

        $total = ((float) $room->price_per_hour) * ($minutos / 60);
        foreach ($items as $item) {
            $total += ((float) $item['unit_price']) * $item['quantity'];
        }

        return round($total, 2);
    }

    /**
     * Converte [['catalog_item_id'=>1,'quantity'=>2], ...] em
     * [id => ['quantity'=>2,'unit_price'=>preço atual]] (soma duplicados, ignora qtd 0).
     */
    public function normalizeItems(array $rows): array
    {
        $qtd = [];
        foreach ($rows as $row) {
            $id = (int) ($row['catalog_item_id'] ?? 0);
            $q = (int) ($row['quantity'] ?? 0);
            if ($id > 0 && $q > 0) {
                $qtd[$id] = ($qtd[$id] ?? 0) + $q;
            }
        }

        $catalogo = CatalogItem::whereIn('id', array_keys($qtd))->get()->keyBy('id');

        $saida = [];
        foreach ($qtd as $id => $q) {
            if ($catalogo->has($id)) {
                // unit_price guarda o preço do momento (histórico não muda se o preço mudar depois)
                $saida[$id] = ['quantity' => $q, 'unit_price' => $catalogo[$id]->price];
            }
        }
        return $saida;
    }

    /** Cria ou atualiza o agendamento e sincroniza os itens (transação atômica). */
    public function save(array $data, ?Booking $booking = null): Booking
    {
        return DB::transaction(function () use ($data, $booking) {
            $room = Room::findOrFail($data['room_id']);
            $items = $this->normalizeItems($data['items'] ?? []);

            $attrs = [
                'member_id'  => $data['member_id'],
                'room_id'    => $data['room_id'],
                'date'       => $data['date'],
                'start_time' => $data['start_time'],
                'end_time'   => $data['end_time'],
                'notes'      => $data['notes'] ?? null,
                'status'     => $data['status'] ?? $booking?->status ?? 'pendente',
                'total'      => $this->calculateTotal($room, $data['start_time'], $data['end_time'], $items),
            ];

            if ($booking) {
                $booking->update($attrs);
            } else {
                $booking = Booking::create($attrs);
            }

            $booking->items()->sync($items);

            return $booking->load(['member', 'room', 'items']);
        });
    }
}
