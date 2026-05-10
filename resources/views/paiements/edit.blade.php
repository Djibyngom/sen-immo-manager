@extends('layouts.app')
@section('title', 'Modifier paiement '.$paiement->reference)
@section('content')<form method="POST" action="{{ route('paiements.update', $paiement) }}">@method('PUT') @include('paiements._form')</form>@endsection
