@extends('layouts.app')
@section('title', 'Modifier contrat '.$contrat->reference)
@section('content')
<form method="POST" action="{{ route('contrats.update', $contrat) }}">@method('PUT') @include('contrats._form')</form>
@endsection
