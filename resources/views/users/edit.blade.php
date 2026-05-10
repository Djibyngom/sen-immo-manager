@extends('layouts.app')
@section('title', 'Modifier : '.$user->nom_complet)
@section('content')<form method="POST" action="{{ route('users.update', $user) }}">@method('PUT') @include('users._form')</form>@endsection
