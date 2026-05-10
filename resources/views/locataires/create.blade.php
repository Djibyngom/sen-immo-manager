@extends('layouts.app')
@section('title', 'Nouveau locataire')
@section('content')
<form method="POST" action="{{ route('locataires.store') }}">@include('locataires._form')</form>
@endsection
