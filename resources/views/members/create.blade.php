@extends('layouts.app')
@section('title', 'Novo membro')
@section('content')
<h1>Novo membro</h1>
<form class="card" method="POST" action="{{ route('members.store') }}">@include('members._form')</form>
@endsection
