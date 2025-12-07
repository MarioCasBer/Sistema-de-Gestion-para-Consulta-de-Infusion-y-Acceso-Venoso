@extends('layouts.app')

@section('title', 'Listado de Empleados')

@section('content')
<div class="d-flex justify-content-between align-items-center">
    <h2>Empleados</h2>
    <a href="{{ route('empleados.create') }}" class="btn btn-nuevo">Nuevo empleado</a>
</div>

{{--Mensajes--}}
@if (session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

@if (session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif

<div class="table-responsive">
    <table class="table table-striped table-bordered table-hover">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Nombre y apellidos</th>
                <th>Rol</th>
                <th>Servicio</th>
                <th>Teléfono</th>
                <th>Email</th>
                <th>Login</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($empleados as $empleado)
            <tr>
                <td>{{ $empleado->id_emple }}</td>
                <td>{{ $empleado->apellidos }}, {{ $empleado->nombre }}</td>
                <td>{{ ucfirst($empleado->rol) }}</td>
                <td>{{ $empleado->servicio }}</td>
                <td>{{ $empleado->telefono }}</td>
                <td>{{ $empleado->email }}</td>
                <td>{{ $empleado->login }}</td>
                <td class="d-flex gap-2 justify-content-center">
                    <a href="{{ route('empleados.edit', $empleado->id_emple) }}" class="btn btn-editar btn-sm">Editar</a>

                    <form action="{{ route('empleados.destroy', $empleado->id_emple) }}" method="POST" onsubmit="return confirm('¿Está seguro de eliminar esta petición?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-eliminar btn-sm">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
