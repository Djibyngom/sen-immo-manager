@extends('layouts.app')
@section('title', 'Modifier : '.$locataire->nom_complet)
@section('content')
<form method="POST" action="{{ route('locataires.update', $locataire) }}">@method('PUT') @include('locataires._form')</form>
@endsection
