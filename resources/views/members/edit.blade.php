@extends('layouts.app')
@section('title', 'Editar membro')
@section('content')
<h1>Editar membro</h1>
<form class="card" method="POST" action="{{ route('members.update', $member) }}">@method('PUT') @include('members._form')</form>
@endsection
