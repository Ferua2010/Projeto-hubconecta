@extends('layouts.app')
@section('title', 'Editar reserva')
@section('content')
<h1>Editar reserva #{{ $booking->id }}</h1>
<form class="card" method="POST" action="{{ route('bookings.update', $booking) }}">@method('PUT') @include('bookings._form')</form>
@endsection
