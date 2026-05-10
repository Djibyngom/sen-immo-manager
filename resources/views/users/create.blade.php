@extends('layouts.app')
@section('title', 'Nouvel utilisateur')
@section('content')<form method="POST" action="{{ route('users.store') }}">@include('users._form')</form>@endsection
