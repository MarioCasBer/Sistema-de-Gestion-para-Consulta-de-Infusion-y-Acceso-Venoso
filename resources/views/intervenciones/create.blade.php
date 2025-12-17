@extends('layouts.app')

@section('title', 'Registrar intervención')

@section('content')
<h2>Registrar intervención</h2>

@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="table-responsive px-1">
    <table class="table table-striped table-bordered table-hover">
        <thead class="table-primary table-intervenciones">
            <tr>
                <th>NHC</th>
                <th>Paciente</th>
                <th>Vía</th>
                <th>Prioridad</th>
                <th>Peticionario</th>
                <th>Servicio</th>
                <th>Observaciones</th>
                <th>Teléfono</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $peticion->paciente->nhc ?? '-' }}</td>
                <td>{{ $peticion->paciente->apellidos ?? '-' }}, {{ $peticion->paciente->nombre ?? '-' }}</td>
                <td>{{ ucfirst($peticion->tipo_via) }}</td>
                <td>{{ ucfirst($peticion->prioridad) }}</td>
                <td>{{ $peticion->peticionario ? $peticion->peticionario->apellidos . ', ' . $peticion->peticionario->nombre : '-' }}</td>
                <td>{{ $peticion->peticionario->servicio ?? '-' }}</td>
                <td>{{ $peticion->observaciones ?? '-' }}</td>
                <td>{{ $peticion->paciente->telefono ?? '-' }}</td>
            </tr>
        </tbody>
    </table>

    {{--Formulario--}}
    <form method="POST" action="{{ route('intervenciones.store') }}">
        @csrf
        <input type="hidden" name="peticion_id" value="{{ $peticion->id_pet }}">

        <div class="mb-1">
            <label>Prestación:</label>
            <input type="text" name="prestacion" value="{{ old('prestacion') }}" required class="form-control form-control-sm" style="max-width: 150px">
            @error('prestacion') <div style="color:red">{{ $message }}</div> @enderror
        </div>

        <div class="mb-1">
            <label>Responsable:</label>
            <select name="responsable_id" required class="form-select form-select-sm">
                <option value="">-- Seleccionar --</option>
                @foreach($empleados as $emp)
                <option value="{{ $emp->id_emple }}" {{ old('responsable_id') == $emp->id_emple ? 'selected' : '' }}>
                    {{ $emp->apellidos }}, {{ $emp->nombre }} ({{ $emp->rol }})
                </option>
                @endforeach
            </select>
            @error('responsable_id') <div style="color:red">{{ $message }}</div> @enderror
        </div>

        <div class="mb-1">
            <label>Informe / Resumen:</label>
            <textarea name="informe" rows="4" cols="60" required class="form-control form-control-sm">{{ old('informe') }}</textarea>
            @error('informe') <div style="color:red">{{ $message }}</div> @enderror
        </div>

        <div class="mb-1">
            <label>Estado de la petición:</label>
            <select name="estado_peticion" class="form-select form-select-sm" style="max-width: 150px">
                <option value="pendiente">Pendiente</option>
                <option value="aceptada" selected>Aceptada</option>
                <option value="realizada">Realizada</option>
                <option value="cancelada">Cancelada</option>
                <option value="aplazada">Aplazada</option>
            </select>
        </div>

        <div class="form-check mb-1" style="max-width: 150px;">
            <label class="form-check-label">Precisa cura</label>
            <input type="checkbox" class="form-check-input" name="requiere_cura" value="1" {{ old('requiere_cura') ? 'checked' : '' }}>
        </div>

        <div class="mb-2">
            <label>Próxima revisión (opcional):</label>
            <input type="date" name="proxima_revision" value="{{ old('proxima_revision') }}" class="form-control form-control-sm" style="max-width: 150px;">
        </div>

        <button type="submit" class="btn btn-aceptar btn-sm mb-1">Guardar intervención</button>
    </form>

    <a href="{{ route('agenda.index') }}" class="btn btn-volver btn-sm">Volver a agenda</a>
</div>
    @endsection
