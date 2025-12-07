@extends('layouts.app')

@section('title', 'Listado de peticiones')

@section('content')
<div class="d-flex justify-content-between align-items-center">
    <h2>Peticiones</h2>
    <a href="{{ route('peticiones.create') }}" class="btn btn-nuevo">Nueva Petición</a>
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
        <thead class="table-primary table-peticiones">
            <tr>
                <th>ID</th>
                <th>NHC</th>
                <th>Paciente</th>
                <th>Cama</th>
                <th>Tipo vía</th>
                <th>Prioridad</th>
                <th>Estado</th>
                <th>Solicitante</th>
                <th>Servicio</th>
                <th>Observaciones</th>
                <th>Fecha agenda</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($peticiones as $peticion)
            <tr>
                <td>{{ $peticion->id_pet }}</td>
                <td>{{ $peticion->paciente->nhc ?? '-' }}</td>
                <td>{{ $peticion->paciente->apellidos ?? '-' }}, {{ $peticion->paciente->nombre ?? '-' }}</td>
                <td>{{ $peticion->paciente->cama ?? '-' }}</td>
                <td>{{ ucfirst($peticion->tipo_via) }}</td>
                <td>{{ ucfirst($peticion->prioridad) }}</td>
                <td>{{ ucfirst($peticion->estado) }}</td>
                <td>{{ $peticion->peticionario->apellidos ?? '-' }}, {{ $peticion->peticionario->nombre ?? '-' }}</td>
                <td>{{ $peticion->peticionario->servicio ?? '-' }}</td>
                <td>{{ $peticion->observaciones ?? '-' }}</td>
                <td>{{ $peticion->fecha_agenda ?? '-' }}</td>
                <td class="d-flex gap-1">
                    <!--Botón Asignar/Citar-->
                    <button onclick="openAgendaModal({{ $peticion->id_pet }})" class="btn btn-aceptar btn-sm">Asignar/Citar</button>

                    <!--Botón Eliminar-->
                    <form action="{{ route('peticiones.destroy', $peticion->id_pet) }}" method="POST" onsubmit="return confirm('¿Está seguro de eliminar esta petición?');">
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

<!--Modal flotante-->
<div id="agendaModal" style="display:none; position:fixed; top:20%; left:50%; transform:translateX(-50%); background:#fff; padding:20px; border:1px solid #ccc; z-index:1000;">
    <h3>Asignar / Citar a agenda</h3>
    <form id="agendaForm" method="POST">
        @csrf
        <input type="hidden" id="modal_peticion_id" name="id_pet">
        <label>Fecha: </label>
        <input type="date" name="fecha_agenda" id="fecha_agenda_modal" required value="{{ \Carbon\Carbon::today()->format('Y-m-d') }}">
        <p id="mensajeHora" style="margin-top:10px; font-weight:bold;"></p>
        <br>
        <button type="submit"class="btn btn-aceptar btn-sm">Confirmar</button>
        <button type="button" onclick="closeAgendaModal()" class="btn btn-volver btn-sm">Cancelar</button>
    </form>
</div>

<a href="{{ route('agenda.index') }}" class="btn btn-volver btn-sm">Ver agenda</a>

<!--JS externo para modal-->
<script src="{{ asset('js/peticiones.js') }}"></script>

@endsection
