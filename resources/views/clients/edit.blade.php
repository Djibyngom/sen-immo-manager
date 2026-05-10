@extends('layouts.app')
@section('title', 'Modifier : '.$client->nom_complet)
@section('content')
<form method="POST" action="{{ route('clients.update', $client) }}">@method('PUT') @include('clients._form')</form>
@endsection
