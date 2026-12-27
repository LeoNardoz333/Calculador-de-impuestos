@extends('layouts.auth')

@section('title', 'Registrarse')

@section('container-class', 'auth-form-container ps-0 w-75')

@section('content')
    @include('auth.register._form')
@endsection
