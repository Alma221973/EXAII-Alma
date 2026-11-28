
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administración de Equipos Informáticos</title>
</head>
<body>

    <header>
        <h1>Sistema de Equipos Informáticos</h1>

        @auth
            <p>Bienvenido, {{ Auth::user()->name }}</p>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Cerrar sesión</button>
            </form>
        @endauth
    </header>

    <main>

        @if (session('exito'))
            <p style="color: green;">
                {{ session('exito') }}
            </p>
        @endif

        @if ($errors->any())
            <div style="color: red;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('contenido')

    </main>

</body>
</html>
