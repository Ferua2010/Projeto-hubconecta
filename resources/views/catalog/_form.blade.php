@csrf
<div class="grid">
    <div><label for="name">Nome</label>
        <input id="name" name="name" value="{{ old('name', $item->name) }}">
        @error('name') <small class="err">{{ $message }}</small> @enderror</div>
    <div><label for="type">Tipo</label>
        <select id="type" name="type">
        @foreach (\App\Models\CatalogItem::TYPES as $k => $v)<option value="{{ $k }}" @selected(old('type', $item->type) === $k)>{{ $v }}</option>@endforeach
        </select>
        @error('type') <small class="err">{{ $message }}</small> @enderror</div>
    <div><label for="category">Categoria</label>
        <input id="category" name="category" value="{{ old('category', $item->category) }}">
        @error('category') <small class="err">{{ $message }}</small> @enderror</div>
    <div><label for="price">Preço (R$)</label>
        <input id="price" name="price" value="{{ old('price', $item->price) }}">
        @error('price') <small class="err">{{ $message }}</small> @enderror</div>
    <div><label for="status">Status</label>
        <select id="status" name="status">
        @foreach (\App\Models\CatalogItem::STATUSES as $k => $v)<option value="{{ $k }}" @selected(old('status', $item->status) === $k)>{{ $v }}</option>@endforeach
        </select>
        @error('status') <small class="err">{{ $message }}</small> @enderror</div>
    <div><label for="duration_minutes">Duração estimada (min) — serviços</label>
        <input id="duration_minutes" type="number" name="duration_minutes" value="{{ old('duration_minutes', $item->duration_minutes) }}">
        @error('duration_minutes') <small class="err">{{ $message }}</small> @enderror</div>
    <div><label for="stock">Estoque (un.) — produtos</label>
        <input id="stock" type="number" name="stock" value="{{ old('stock', $item->stock) }}">
        @error('stock') <small class="err">{{ $message }}</small> @enderror</div>
</div>
<label for="description">Descrição</label>
<textarea id="description" name="description" rows="3">{{ old('description', $item->description) }}</textarea>
@error('description') <small class="err">{{ $message }}</small> @enderror
<p><button class="btn" type="submit">Salvar</button> <a class="btn sec" href="{{ route('catalog.index') }}">Cancelar</a></p>
