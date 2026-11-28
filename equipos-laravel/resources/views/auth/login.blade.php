
@extends('layouts.app')

@section('contenido')

<h2>Iniciar sesión</h2>

<form method="POST" action="{{ route('login.store') }}">
    @csrf

    <div>
        <label for="username">Usuario</label>

        <input
            type="text"
            id="username"
            name="username"
            value="{{ old('username') }}"
            required
            autofocus
        >
    </div>

    <div>
        <label for="password">Contraseña</label>

        <input
            type="password"
            id="password"
            name="password"
            required
        >
    </div>

    <button type="submit">Iniciar sesión</button>
</form>

@endsection
