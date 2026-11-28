
@extends('layouts.app')

@section('contenido')

<h1>Editar equipo</h1>

<form method="POST" action="{{ route('equipos.update', $equipo->id) }}">
    @csrf
    @method('PUT')

    <div>
        <label for="codigo">Código</label>
        <input type="text" id="codigo" name="codigo"
               maxlength="30"
               value="{{ old('codigo', $equipo->codigo) }}" required>
    </div>

    <div>
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre"
               maxlength="100"
               value="{{ old('nombre', $equipo->nombre) }}" required>
    </div>

    <div>
        <label for="marca">Marca</label>
        <input type="text" id="marca" name="marca"
               maxlength="80"
               value="{{ old('marca', $equipo->marca) }}" required>
    </div>

    <div>
        <label for="fecha_adquisicion">Fecha de adquisición</label>
        <input type="date" id="fecha_adquisicion"
               name="fecha_adquisicion"
               max="{{ date('Y-m-d') }}"
               value="{{ old('fecha_adquisicion', $equipo->fecha_adquisicion) }}"
               required>
    </div>

    <div>
        <label for="estado">Estado</label>

        <select id="estado" name="estado" required>
            <option value="">Seleccione un estado</option>

            <option value="disponible"
                @selected(old('estado', $equipo->estado) == 'disponible')>
                Disponible
            </option>

            <option value="asignado"
                @selected(old('estado', $equipo->estado) == 'asignado')>
                Asignado
            </option>

            <option value="mantenimiento"
                @selected(old('estado', $equipo->estado) == 'mantenimiento')>
                Mantenimiento
            </option>
        </select>
    </div>

    <button type="submit">Actualizar equipo</button>

    <a href="{{ route('equipos.index') }}">Cancelar</a>

</form>

@endsection
