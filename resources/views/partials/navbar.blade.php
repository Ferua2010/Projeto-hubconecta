<nav class="navbar">
    <a class="brand" href="{{ route('bookings.index') }}">HubConecta</a>
    <a href="{{ route('bookings.index') }}">Agendamentos</a>
    <a href="{{ route('members.index') }}">Membros</a>
    <a href="{{ route('catalog.index') }}">Catálogo</a>
    <span class="mut" style="color:#e0e7ff">{{ auth()->user()->name }}</span>
    <form method="POST" action="{{ route('logout') }}" class="inline">
        @csrf
        <button type="submit">Sair</button>
    </form>
</nav>
