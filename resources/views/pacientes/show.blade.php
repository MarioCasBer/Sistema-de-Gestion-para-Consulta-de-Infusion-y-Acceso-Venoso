@extends('layouts.app')

@section('title', 'Detalle del Paciente ' . $paciente->nombre)

@section('content')
<!-- Datos del paciente -->
<h2>{{ $paciente->nombre }} {{ $paciente->apellidos }}</h2>

<ul class="list-group datos-resumen mb-3">
    <li class="list-group-item d-flex">
        <strong class="me-2">NHC:</strong> {{ $paciente->nhc }}
    </li>
    <li class="list-group-item d-flex">
        <strong class="me-2">DNI:</strong> {{ $paciente->dni }}
    </li>
    <li class="list-group-item d-flex">
        <strong class="me-2">Fecha Nac:</strong> {{ $paciente->fecha_nac }}
    </li>
    <li class="list-group-item d-flex">
        <strong class="me-2">Dirección:</strong> {{ $paciente->direccion }}
    </li>
    <li class="list-group-item d-flex">
        <strong class="me-2">Teléfono 1:</strong> {{ $paciente->telefono1 }}
    </li>
    <li class="list-group-item d-flex">
        <strong class="me-2">Teléfono 2:</strong> {{ $paciente->telefono2 }}
    </li>
    <li class="list-group-item d-flex">
        <strong class="me-2">Cama:</strong> {{ $paciente->cama ?? '-' }}
    </li>
</ul>
<hr>
<h2>Historial de intervenciones</h2>

@if($paciente->peticiones->count() > 0)
<div class="table-responsive">
    <table class="table table-striped table-bordered">
        <thead class="table-primary table-intervenciones">
            <tr>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Prestación</th>
                <th>Motivo Petición</th>
                <th>Peticionario</th>
                <th>Servicio</th>
                <th>Responsable</th>
                <th>Puesto</th>
                <th>Informe</th>
            </tr>
        </thead>
        <tbody>
            @foreach($paciente->intervenciones->sortByDesc('fecha_intervencion') as $i)
            <tr>
                <td>{{ $i->fecha_intervencion ?? '-' }}</td>
                <td>{{ $i->hora_intervencion ?? '-' }}</td>
                <td>{{ ucfirst($i->prestacion ?? '-') }}</td>
                <td>{{ $i->peticion->motivo_pet ?? '-' }}</td>
                <td>{{ $i->peticion->peticionario->apellidos ?? '-' }}, {{ $i->peticion->peticionario->nombre ?? '-' }}</td>
                <td>{{ $i->peticion->peticionario->servicio ?? '-' }}</td>
                <td>{{ $i->responsable->apellidos ?? '-' }}, {{ $i->responsable->nombre ?? '-' }}</td>
                <td>{{ $i->responsable->rol ?? '-' }}</td>
                <td>{{ $i->informe ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<br>

<a href="{{ route('pacientes.index') }}" class="btn btn-volver btn-sm">Volver al listado de pacientes</a>
@else
<p>No hay peticiones registradas para este paciente.</p>
@endif

@endsection
