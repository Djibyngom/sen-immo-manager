@extends('layouts.app')
@section('title', 'Nouveau paiement')
@section('content')<form method="POST" action="{{ route('paiements.store') }}">@include('paiements._form')</form>@endsection
