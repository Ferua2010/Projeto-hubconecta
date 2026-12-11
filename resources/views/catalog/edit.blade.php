@extends('layouts.app')
@section('title', 'Editar item')
@section('content')
<h1>Editar produto / serviço</h1>
<form class="card" method="POST" action="{{ route('catalog.update', $item) }}">@method('PUT') @include('catalog._form')</form>
@endsection
