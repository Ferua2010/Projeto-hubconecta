@extends('layouts.app')
@section('title', 'Entrar')
@section('content')
<div class="card" style="max-width:400px;margin:60px auto">
    <h1>HubConecta — Login</h1>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label for="email">E-mail</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        @error('email') <small class="err">{{ $message }}</small> @enderror

        <label for="password">Senha</label>
        <input id="password" type="password" name="password" required>
        @error('password') <small class="err">{{ $message }}</small> @enderror

        <label><input type="checkbox" name="remember" value="1" style="width:auto"> Manter conectado</label>
        <p><button class="btn" type="submit">Entrar</button></p>
    </form>
</div>
@endsection
