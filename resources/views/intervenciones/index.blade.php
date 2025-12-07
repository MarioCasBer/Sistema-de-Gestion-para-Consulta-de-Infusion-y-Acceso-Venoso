@extends('layouts.app')

@section('title', 'Intervenciones')

@section('content')
<h2>Intervenciones registradas</h2>

<div class="table-responsive">
<table class="table table-striped table-bordered">
    <thead class="table-primary table-intervenciones">
        <tr>
            <th>ID</th>
            <th>Fecha</th>
            <th>Hora</th>
            <th>NHC</th>
            <th>Paciente</th>
            <th>Prestación</th>
            <th>Informe</th>
            <th>Responsable</th>
            <th>Puesto</th>
            <th>Peticionario</th>
            <th>Servicio</th>
        </tr>
    </thead>

    <tbody>
        @foreach($intervenciones as $i)
        <tr>
            <td>{{ $i->id_int }}</td>
            <td>{{ $i->fecha_intervencion ?? '-' }}</td>
            <td>{{ $i->hora_intervencion ?? '-' }}</td>
            <td>{{ $i->peticion->paciente->nhc ?? '-' }}</td>
            <td>{{ $i->peticion->paciente->apellidos ?? '-' }}, {{ $i->peticion->paciente->nombre ?? '-' }}</td>
            <td>{{ ucfirst($i->prestacion ?? '-') }}</td>
            <td>{{ $i->informe ?? '-' }}</td>
            <td>{{ $i->responsable->apellidos ?? '-' }}, {{ $i->responsable->nombre ?? '-' }}</td>
            <td>{{ $i->responsable->rol ?? '-' }}</td>
            <td>{{ $i->peticion->peticionario->apellidos ?? '-' }}, {{ $i->peticion->peticionario->nombre ?? '-' }}</td>
            <td>{{ $i->peticion->peticionario->servicio ?? '-' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
