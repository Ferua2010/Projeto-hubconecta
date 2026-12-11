@extends('layouts.app')
@section('title', 'Agendamentos')
@section('content')
<div class="top"><h1>Agendamentos de salas</h1><a class="btn" href="{{ route('bookings.create') }}">+ Nova reserva</a></div>

<form class="card filters" method="GET">
    <div><label>Membro</label><input name="search" value="{{ request('search') }}"></div>
    <div><label>Sala</label>
        <select name="room_id"><option value="">Todas</option>
        @foreach ($rooms as $r)<option value="{{ $r->id }}" @selected(request('room_id') == $r->id)>{{ $r->name }}</option>@endforeach
        </select></div>
    <div><label>Data</label><input type="date" name="date" value="{{ request('date') }}"></div>
    <div><label>Status</label>
        <select name="status"><option value="">Todos</option>
        @foreach (\App\Models\Booking::STATUSES as $k => $v)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>@endforeach
        </select></div>
    <div><button class="btn" type="submit">Filtrar</button> <a class="btn sec" href="{{ route('bookings.index') }}">Limpar</a></div>
</form>

<div class="card table-wrap">
<table>
    <thead><tr><th>Data</th><th>Horário</th><th>Sala</th><th>Membro</th><th>Total</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse ($bookings as $b)
        <tr>
            <td>{{ $b->date->format('d/m/Y') }}</td>
            <td>{{ $b->inicio }} – {{ $b->fim }}</td>
            <td>{{ $b->room->name }}</td>
            <td>{{ $b->member->name }}</td>
            <td>R$ {{ number_format($b->total, 2, ',', '.') }}</td>
            <td>
                <form class="inline" method="POST" action="{{ route('bookings.status', $b) }}">
                    @csrf @method('PATCH')
                    <select name="status" style="width:auto" onchange="this.form.submit()">
                    @foreach (\App\Models\Booking::STATUSES as $k => $v)<option value="{{ $k }}" @selected($b->status === $k)>{{ $v }}</option>@endforeach
                    </select>
                </form>
            </td>
            <td><a class="btn sm" href="{{ route('bookings.show', $b) }}">Ver</a></td>
        </tr>
    @empty
        <tr><td colspan="7" class="mut">Nenhum agendamento encontrado.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $bookings->links() }}
</div>
@endsection
