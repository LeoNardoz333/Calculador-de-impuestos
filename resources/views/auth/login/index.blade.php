@extends('layouts.auth')

@section('title', 'Inicio de sesión')

@section('container-class', 'auth-form-container glass-container form-login-container')

@section('content')
    @include('auth.login._form')

    <p class="text-center mt-3">
        ¿No tienes una cuenta?
        <a href="{{ route('auth.register.index') }}">
            Regístrate aquí
        </a>
    </p>
@endsection