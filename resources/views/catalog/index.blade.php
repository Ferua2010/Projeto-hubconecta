@extends('layouts.app')
@section('title', 'Catálogo')
@section('content')
<div class="top"><h1>Catálogo de Produtos e Serviços</h1><a class="btn" href="{{ route('catalog.create') }}">+ Novo item</a></div>

<form class="card filters" method="GET">
    <div><label>Buscar</label><input name="search" value="{{ request('search') }}"></div>
    <div><label>Tipo</label>
        <select name="type"><option value="">Todos</option>
        @foreach (\App\Models\CatalogItem::TYPES as $k => $v)<option value="{{ $k }}" @selected(request('type') === $k)>{{ $v }}</option>@endforeach
        </select></div>
    <div><label>Categoria</label>
        <select name="category"><option value="">Todas</option>
        @foreach ($categories as $c)<option value="{{ $c }}" @selected(request('category') === $c)>{{ $c }}</option>@endforeach
        </select></div>
    <div><label>Status</label>
        <select name="status"><option value="">Todos</option>
        @foreach (\App\Models\CatalogItem::STATUSES as $k => $v)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>@endforeach
        </select></div>
    <div><label>Ordenar por preço</label>
        <select name="sort"><option value="">Nome</option>
        <option value="price_asc" @selected(request('sort') === 'price_asc')>Menor preço</option>
        <option value="price_desc" @selected(request('sort') === 'price_desc')>Maior preço</option></select></div>
    <div><button class="btn" type="submit">Filtrar</button> <a class="btn sec" href="{{ route('catalog.index') }}">Limpar</a></div>
</form>

<div class="cards">
@forelse ($items as $item)
    <div class="card">
        <span class="badge">{{ \App\Models\CatalogItem::TYPES[$item->type] }}</span>
        <span class="badge {{ $item->status }}">{{ \App\Models\CatalogItem::STATUSES[$item->status] }}</span>
        <h3 style="margin:8px 0 4px">{{ $item->name }}</h3>
        <div class="mut">{{ $item->category }}</div>
        <p>{{ $item->description }}</p>
        <div class="price">R$ {{ number_format($item->price, 2, ',', '.') }}</div>
        <div class="mut">
            @if ($item->type === 'servico') Duração: {{ $item->duration_minutes }} min
            @else Estoque: {{ $item->stock }} un. @endif
        </div>
        <p>
            <a class="btn sm" href="{{ route('catalog.edit', $item) }}">Editar</a>
            <form class="inline" method="POST" action="{{ route('catalog.destroy', $item) }}" onsubmit="return confirm('Excluir este item?')">
                @csrf @method('DELETE')
                <button class="btn sm danger" type="submit">Excluir</button>
            </form>
        </p>
    </div>
@empty
    <p class="mut">Nenhum item encontrado.</p>
@endforelse
</div>
{{ $items->links() }}
@endsection
