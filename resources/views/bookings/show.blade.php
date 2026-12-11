@extends('layouts.app')
@section('title', 'Reserva #'.$booking->id)
@section('content')
<div class="top">
    <h1>Reserva #{{ $booking->id }} <span class="badge {{ $booking->status }}">{{ \App\Models\Booking::STATUSES[$booking->status] }}</span></h1>
    <div>
        @if ($booking->isEditable()) <a class="btn" href="{{ route('bookings.edit', $booking) }}">Editar</a> @endif
        @if ($booking->status !== 'cancelado')
        <form class="inline" method="POST" action="{{ route('bookings.status', $booking) }}" onsubmit="return confirm('Cancelar esta reserva?')">
            @csrf @method('PATCH') <input type="hidden" name="status" value="cancelado">
            <button class="btn danger" type="submit">Cancelar reserva</button>
        </form>
        @endif
        <a class="btn sec" href="{{ route('bookings.index') }}">Voltar</a>
    </div>
</div>

<div class="card grid">
    <div><div class="mut">Membro</div><strong>{{ $booking->member->name }}</strong><div class="mut">{{ $booking->member->cpf_cnpj_formatado }}</div></div>
    <div><div class="mut">Sala</div><strong>{{ $booking->room->name }}</strong></div>
    <div><div class="mut">Data</div><strong>{{ $booking->date->format('d/m/Y') }}</strong></div>
    <div><div class="mut">Horário</div><strong>{{ $booking->inicio }} – {{ $booking->fim }}</strong></div>
</div>

<div class="card table-wrap">
    <h3 style="margin-top:0">Itens extras</h3>
    <table>
        <thead><tr><th>Item</th><th>Qtd</th><th>Unitário</th><th>Subtotal</th></tr></thead>
        <tbody>
        @forelse ($booking->items as $it)
            <tr><td>{{ $it->name }}</td><td>{{ $it->pivot->quantity }}</td>
                <td>R$ {{ number_format($it->pivot->unit_price, 2, ',', '.') }}</td>
                <td>R$ {{ number_format($it->pivot->unit_price * $it->pivot->quantity, 2, ',', '.') }}</td></tr>
        @empty
            <tr><td colspan="4" class="mut">Sem itens extras.</td></tr>
        @endforelse
        </tbody>
    </table>
    <p class="price">Total: R$ {{ number_format($booking->total, 2, ',', '.') }}</p>
    @if ($booking->notes) <p class="mut">Obs.: {{ $booking->notes }}</p> @endif
</div>
@endsection
