@extends('layouts.app')
@section('title', 'Planifier une visite')
@section('content')<form method="POST" action="{{ route('visiteurs.store') }}">@include('visiteurs._form')</form>@endsection
