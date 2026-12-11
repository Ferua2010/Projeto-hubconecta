@extends('layouts.app')
@section('title', 'Novo item')
@section('content')
<h1>Novo produto / serviço</h1>
<form class="card" method="POST" action="{{ route('catalog.store') }}">@include('catalog._form')</form>
@endsection
