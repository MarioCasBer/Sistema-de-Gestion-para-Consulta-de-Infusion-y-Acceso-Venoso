@extends('layouts.app')

@section('title', 'Editar Paciente ' . $paciente->nombre)

@section('content')
<h2>Editar paciente</h2>

@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ route('pacientes.update', $paciente->nhc) }}">
    @csrf
    @method('PUT') <!-- Laravel interpreta POST como PUT -->

    <div class="mb-1">
    <label>NHC:</label>
    <input type="text" name="nhc" value="{{ old('nhc', $paciente->nhc) }}" required class="form-control form-control-sm" style="width: 150px">
    </div>
<div class="mb-1">
    <label>Nombre:</label>
    <input type="text" name="nombre" value="{{ old('nombre', $paciente->nombre) }}" required class="form-control form-control-sm">
    </div>
<div class="mb-1">
    <label>Apellidos:</label>
    <input type="text" name="apellidos" value="{{ old('apellidos', $paciente->apellidos) }}" required class="form-control form-control-sm">
    </div>
<div class="mb-1">
    <label>DNI:</label>
    <input type="text" name="dni" value="{{ old('dni', $paciente->dni) }}" required class="form-control form-control-sm" style="width: 150px">
    </div>
<div class="mb-1">
    <label>Fecha de nacimiento:</label>
    <input type="date" name="fecha_nac" value="{{ old('fecha_nac', $paciente->fecha_nac) }}" required class="form-control form-control-sm" style="width: 150px">
    </div>
<div class="mb-1">
    <label>Dirección:</label>
    <input type="text" name="direccion" value="{{ old('direccion', $paciente->direccion) }}" required class="form-control form-control-sm">
    </div>
<div class="mb-1">
    <label>Teléfono 1:</label>
    <input type="text" name="telefono1" value="{{ old('telefono1', $paciente->telefono1) }}" required class="form-control form-control-sm" style="width: 150px">
    </div>
<div class="mb-1">
    <label>Teléfono 2:</label>
    <input type="text" name="telefono2" value="{{ old('telefono2', $paciente->telefono2) }}" class="form-control form-control-sm" style="width: 150px">
    </div>
    <div class="mb-2">
    <label>Cama:</label>
    <input type="text" name="cama" value="{{ old('cama', $paciente->cama) }}" 
           class="form-control form-control-sm" style="width: 150px">
    </div>

    <button type="submit" class="btn btn-aceptar btn-sm mb-1">Actualizar</button>
</form>

<a href="{{ route('pacientes.index') }}" class="btn btn-volver btn-sm">Volver al listado de pacientes</a>
@endsection
