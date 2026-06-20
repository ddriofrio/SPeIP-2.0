@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Gestión de Entidades</h2>

    <!-- Botón para registrar nueva entidad -->
    <a href="{{ route('entidades.create') }}" class="btn btn-primary mb-3">Registrar Entidad</a>

    <!-- Tabla de entidades -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>RUC</th>
                <th>Nombre</th>
                <th>Tipo</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($entidades as $entidad)
            <tr>
                <td>{{ $entidad->ruc }}</td>
                <td>{{ $entidad->nombre }}</td>
                <td>{{ $entidad->tipo }}</td>
                <td>{{ $entidad->correo }}</td>
                <td>{{ $entidad->telefono }}</td>
                <td>{{ $entidad->estado }}</td>
                <td>
                    <a href="{{ route('entidades.edit', $entidad->id) }}" class="btn btn-warning btn-sm">Editar</a>
                    <a href="{{ route('entidades.show', $entidad->id) }}" class="btn btn-info btn-sm">Consultar</a>
                    <form action="{{ route('entidades.destroy', $entidad->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Inhabilitar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
