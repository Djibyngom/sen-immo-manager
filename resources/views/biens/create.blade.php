@extends('layouts.app')
@section('title', 'Nouveau bien')
@section('content')
<form method="POST" action="{{ route('biens.store') }}" enctype="multipart/form-data">
    @include('biens._form')
</form>
@endsection
