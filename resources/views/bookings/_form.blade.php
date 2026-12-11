@csrf
@php
    $selecionados = $booking->exists ? $booking->items->pluck('pivot.quantity', 'id') : collect();
@endphp
<div class="grid">
    <div><label for="member_id">Membro / Empresa</label>
        <select id="member_id" name="member_id"><option value="">Selecione…</option>
        @foreach ($members as $m)<option value="{{ $m->id }}" @selected(old('member_id', $booking->member_id) == $m->id)>{{ $m->name }}</option>@endforeach
        </select>
        @error('member_id') <small class="err">{{ $message }}</small> @enderror</div>
    <div><label for="room_id">Sala</label>
        <select id="room_id" name="room_id"><option value="">Selecione…</option>
        @foreach ($rooms as $r)<option value="{{ $r->id }}" @selected(old('room_id', $booking->room_id) == $r->id)>{{ $r->name }} — R$ {{ number_format($r->price_per_hour, 2, ',', '.') }}/h</option>@endforeach
        </select>
        @error('room_id') <small class="err">{{ $message }}</small> @enderror</div>
    <div><label for="date">Data</label>
        <input id="date" type="date" name="date" value="{{ old('date', $booking->date?->toDateString()) }}">
        @error('date') <small class="err">{{ $message }}</small> @enderror</div>
    <div><label for="start_time">Início</label>
        <input id="start_time" type="time" name="start_time" value="{{ old('start_time', $booking->exists ? $booking->inicio : '') }}">
        @error('start_time') <small class="err">{{ $message }}</small> @enderror</div>
    <div><label for="end_time">Término</label>
        <input id="end_time" type="time" name="end_time" value="{{ old('end_time', $booking->exists ? $booking->fim : '') }}">
        @error('end_time') <small class="err">{{ $message }}</small> @enderror</div>
    @if ($booking->exists)
    <div><label for="status">Status</label>
        <select id="status" name="status">
        @foreach (\App\Models\Booking::STATUSES as $k => $v)<option value="{{ $k }}" @selected(old('status', $booking->status) === $k)>{{ $v }}</option>@endforeach
        </select>
        @error('status') <small class="err">{{ $message }}</small> @enderror</div>
    @endif
</div>

<h3>Itens extras</h3>
@error('items') <small class="err">{{ $message }}</small> @enderror
<div class="table-wrap">
<table>
    <thead><tr><th>Item</th><th>Tipo</th><th>Preço</th><th style="width:110px">Quantidade</th></tr></thead>
    <tbody>
    @foreach ($items as $i => $item)
        <tr>
            <td>{{ $item->name }}<div class="mut">{{ $item->category }}</div></td>
            <td>{{ \App\Models\CatalogItem::TYPES[$item->type] }}</td>
            <td>R$ {{ number_format($item->price, 2, ',', '.') }}</td>
            <td>
                <input type="hidden" name="items[{{ $i }}][catalog_item_id]" value="{{ $item->id }}">
                <input type="number" min="0" max="99" name="items[{{ $i }}][quantity]"
                       value="{{ old("items.$i.quantity", $selecionados[$item->id] ?? 0) }}">
                @error("items.$i.quantity") <small class="err">{{ $message }}</small> @enderror
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>

<label for="notes">Observações</label>
<textarea id="notes" name="notes" rows="2">{{ old('notes', $booking->notes) }}</textarea>
@error('notes') <small class="err">{{ $message }}</small> @enderror
<p class="mut">O total (horas da sala × preço/hora + itens) é calculado automaticamente ao salvar.</p>
<p><button class="btn" type="submit">Salvar</button> <a class="btn sec" href="{{ route('bookings.index') }}">Cancelar</a></p>
