@extends('layouts.app')
@section('title', 'Nouveau client')
@section('content')
<form method="POST" action="{{ route('clients.store') }}">@include('clients._form')</form>
@endsection
