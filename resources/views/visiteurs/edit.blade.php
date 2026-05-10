@extends('layouts.app')
@section('title', 'Modifier visite')
@section('content')<form method="POST" action="{{ route('visiteurs.update', $visiteur) }}">@method('PUT') @include('visiteurs._form')</form>@endsection
