@extends('layouts.app')
@section('title', 'Membros')
@section('content')
<div class="top"><h1>Empresas / Membros</h1><a class="btn" href="{{ route('members.create') }}">+ Novo membro</a></div>

<form class="card filters" method="GET">
    <div><label>Buscar (nome, e-mail ou CPF/CNPJ)</label><input name="search" value="{{ request('search') }}"></div>
    <div><button class="btn" type="submit">Filtrar</button> <a class="btn sec" href="{{ route('members.index') }}">Limpar</a></div>
</form>

<div class="card table-wrap">
<table>
    <thead><tr><th>Nome</th><th>CPF/CNPJ</th><th>E-mail</th><th>Telefone</th><th>Plano</th><th>Reservas</th><th></th></tr></thead>
    <tbody>
    @forelse ($members as $m)
        <tr>
            <td>{{ $m->name }}</td>
            <td>{{ $m->cpf_cnpj_formatado }}</td>
            <td>{{ $m->email }}</td>
            <td>{{ $m->phone }}</td>
            <td><span class="badge">{{ \App\Models\Member::PLANS[$m->plan] ?? $m->plan }}</span></td>
            <td>{{ $m->bookings_count }}</td>
            <td>
                <a class="btn sm" href="{{ route('members.edit', $m) }}">Editar</a>
                <form class="inline" method="POST" action="{{ route('members.destroy', $m) }}" onsubmit="return confirm('Excluir este membro?')">
                    @csrf @method('DELETE')
                    <button class="btn sm danger" type="submit">Excluir</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="mut">Nenhum membro encontrado.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $members->links() }}
</div>
@endsection
