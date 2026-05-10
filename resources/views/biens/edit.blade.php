@extends('layouts.app')
@section('title', 'Modifier le bien : '.$bien->titre)
@section('content')
<form method="POST" action="{{ route('biens.update', $bien) }}" enctype="multipart/form-data">
    @method('PUT')
    @include('biens._form')
</form>
@endsection
