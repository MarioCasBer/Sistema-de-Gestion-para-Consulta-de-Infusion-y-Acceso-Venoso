@extends('layouts.app')

@section('title', 'Agenda del día')

@section('content')
<h2 class="mb-1 mb-lg-3">Agenda del {{ \Carbon\Carbon::parse($fecha)->format('d/m/Y') }}</h2>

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

<form method="GET" action="{{ route('agenda.index') }}" class="input-group mb-1 mb-lg-3" style="max-width: 380px;">
    <label class="input-group-text">Seleccionar fecha:</label>
    <input type="date" name="fecha" value="{{ $fecha }}" class="form-control">
    <button type="submit" class="btn btn-volver btn-sm">Ver agenda</button>
</form>


<div class="table-responsive">
<table class="table table-striped table-bordered table-hover">
    <thead class="table-primary table-agenda">
        <tr>
            <th>Hora</th>
            <th>NHC</th>
            <th>Paciente</th>
            <th>Cama</th>
            <th>Prestación</th>
            <th>Prioridad</th>
            <th>Estado</th>
            <th>Peticionario</th>
            <th>Servicio</th>
            <th>Observaciones</th>
            <th>Teléfono</th>
            <th>Intervenciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($peticiones_agendadas as $p)
        <tr>
            <td>{{ $p->hora_agenda }}</td>
            <td>{{ $p->paciente->nhc ?? '-' }}</td>
            <td>
                <a href="javascript:void(0)" 
                   onclick="openIntervencionPanel(
                        '{{ $p->paciente->nhc ?? '-' }}',
                        '{{ $p->paciente->nombre ?? '-' }}',
                        '{{ $p->paciente->apellidos ?? '-' }}'
                    )">

                    {{ $p->paciente->apellidos ?? '-' }}, {{ $p->paciente->nombre ?? '-' }}
                </a>
            </td>
            <td>{{ $p->paciente->cama ?? '-' }}</td>
            <td>{{ ucfirst($p->tipo_via) }}</td>
            <td>{{ ucfirst($p->prioridad) }}</td>
            <td>{{ ucfirst($p->estado) }}</td>
            <td>{{ $p->peticionario ? $p->peticionario->apellidos . ', ' . $p->peticionario->nombre : '-' }}</td>
            <td>{{ $p->peticionario->servicio ?? '-' }}</td>
            <td>{{ $p->observaciones ?? '-' }}</td>
            <td>{{ $p->paciente->telefono ?? '-' }}</td>
            <td class="d-flex gap-2 justify-content-center">
                <a href="{{ route('intervenciones.create', $p->id_pet) }}" class="btn btn-aceptar btn-sm">Intervención</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>
<hr>

<!--Panel inferior de intervenciones-->
<div id="panel-intervencion" style="display:none">
    <h3 id="panel-titulo">Intervenciones de <span id="p_nhc_titulo"></span> - <span id="p_nombre_titulo"></span>, <span id="p_apellido_titulo"></span></h3>

    <form method="POST" action="{{ route('intervenciones.store') }}">
        @csrf
        <input type="hidden" name="peticion_id" id="form_peticion_id">

        <table class="table table-striped table-bordered">
            <thead class="table-primary table-intervenciones">
                <tr>
                    <th>Prestación</th>
                    <th>Responsable</th>
                    <th>Informe</th>
                    <th>Estado petición</th>
                    <th>Precisa cura</th>
                    <th>Próxima revisión</th>
                </tr>
            </thead>
            <tbody>
                
            </tbody>
        </table>
    </form>
</div>

<script src="{{ asset('js/agenda_intervenciones.js') }}"></script>
@endsection
