@extends('layouts.app')

@section('title', 'Nueva Petición')

@section('content')
<h2>Nueva Petición</h2>

@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('peticiones.store') }}" method="POST">
    @csrf

    <div class="mb-1">
        <label for="paciente_nhc">Paciente:</label>
        <select name="paciente_nhc" id="paciente_nhc" required class="form-select form-select-sm">
            <option value="">Seleccionar paciente</option>
            @foreach($pacientes as $paciente)
            <option value="{{ $paciente->nhc }}" {{ old('paciente_nhc') == $paciente->nhc ? 'selected' : '' }}>
                {{ $paciente->apellidos }}, {{ $paciente->nombre }}
            </option>
            @endforeach
        </select>
        @error('paciente_nhc')
        <div style="color:red">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-1">
        <label for="peticionario_id">Peticionario:</label>
        <select name="peticionario_id" id="peticionario_id" required class="form-select form-select-sm">
            <option value="">Seleccionar empleado</option>
            @foreach($empleados as $empleado)
            <option value="{{ $empleado->id_emple }}" 
                    {{ old('peticionario_id') == $empleado->id_emple ? 'selected' : '' }}>
                {{ $empleado->apellidos }}, {{ $empleado->nombre }}
            </option>
            @endforeach
        </select>
        @error('peticionario_id')
        <div style="color:red">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-1">
        <label for="tipo_via">Tipo de vía:</label>
        <input type="text" name="tipo_via" id="tipo_via" value="{{ old('tipo_via') }}" required class="form-control form-control-sm" style="width: 150px">
        @error('tipo_via')
        <div style="color:red">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-1">
        <label for="prioridad">Prioridad:</label>
        <select name="prioridad" id="prioridad" required class="form-select form-select-sm" style="width: 150px">
            <option value="normal" {{ old('prioridad') == 'normal' ? 'selected' : '' }}>Normal</option>
            <option value="alta" {{ old('prioridad') == 'alta' ? 'selected' : '' }}>Alta</option>
            <option value="urgente" {{ old('prioridad') == 'urgente' ? 'selected' : '' }}>Urgente</option>
        </select>
        @error('prioridad')
        <div style="color:red">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-1">
        <label for="motivo_pet">Motivo:</label>
        <input type="text" name="motivo_pet" id="motivo_pet" value="{{ old('motivo_pet') }}" required class="form-control form-control-sm">
        @error('motivo_pet')
        <div style="color:red">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-1">
        <label for="observaciones">Observaciones:</label>
        <textarea name="observaciones" id="observaciones" class="form-control form-control-sm">{{ old('observaciones') }}</textarea>
        @error('observaciones')
        <div style="color:red">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" onclick="return confirm('¿Desea crear la petición?')"
            class="btn btn-aceptar btn-sm mb-1">Crear Petición</button>
</form>

<a href="{{ route('peticiones.index') }}" class="btn btn-volver btn-sm">Volver al listado de peticiones</a>
@endsection
