@extends('layouts.app')
@section('title', 'Nouveau contrat')
@section('content')
<form method="POST" action="{{ route('contrats.store') }}">@include('contrats._form')</form>
@endsection
