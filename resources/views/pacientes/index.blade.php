@extends('layouts.app')

@section('title', 'Listado de Pacientes')

@section('content')
<div class="d-flex justify-content-between align-items-center">
    <h2>Pacientes</h2>
    <a href="{{ route('pacientes.create') }}" class="btn btn-nuevo">Nuevo paciente</a>
</div>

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
                <th>NHC</th>
                <th>Nombre</th>
                <th>Fecha Nac</th>
                <th>Dirección</th>
                <th>Teléfono 1</th>
                <th>Teléfono 2</th>
                <th>Cama</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pacientes as $paciente)
            <tr>
                <td>{{ $paciente->nhc }}</td>
                <td>
                    <a href="{{ route('pacientes.show', $paciente->nhc) }}" class="paciente-link">
                        {{ $paciente->nombre }} {{ $paciente->apellidos }}
                    </a>
                </td>
                <td>{{ \Carbon\Carbon::parse($paciente->fecha_nac)->format('d-m-Y') }}</td>
                <td>{{ $paciente->direccion }}</td>
                <td>{{ $paciente->telefono1 }}</td>
                <td>{{ $paciente->telefono2 }}</td>
                <td>{{ $paciente->cama ?? '-' }}</td>
                <td class="d-flex gap-2 justify-content-center">
                    <a href="{{ route('pacientes.edit', $paciente->nhc) }}" class="btn btn-editar btn-sm">Editar</a>

                    <form action="{{ route('pacientes.destroy', $paciente->nhc) }}" method="POST" onsubmit="return confirm('¿Está seguro de eliminar esta petición?');">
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
