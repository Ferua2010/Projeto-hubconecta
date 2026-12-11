@extends('layouts.app')
@section('title', 'Nova reserva')
@section('content')
<h1>Nova reserva</h1>
<form class="card" method="POST" action="{{ route('bookings.store') }}">@include('bookings._form')</form>
@endsection
