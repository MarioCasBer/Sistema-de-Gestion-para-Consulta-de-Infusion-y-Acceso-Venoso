@extends('layouts.app')

@section('title', 'Editar Empleado ' . $empleado->nombre)

@section('content')
<h2>Editar empleado</h2>

@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ route('empleados.update', $empleado->id_emple) }}">
    @csrf
    @method('PUT')

    <div class="mb-1">
        <label>Nombre:</label>
        <input type="text" name="nombre" value="{{ old('nombre', $empleado->nombre) }}" required class="form-control form-control-sm">
    </div>
    
    <div class="mb-1">
        <label>Apellidos:</label>
        <input type="text" name="apellidos" value="{{ old('apellidos', $empleado->apellidos) }}" required class="form-control form-control-sm">
    </div>
    
    <div class="mb-1">
        <label>Rol:</label>
        <input type="text" name="rol" value="{{ old('rol', $empleado->rol) }}" required class="form-control form-control-sm" style="width: 200px">
    </div>
    
    <div class="mb-1">
        <label>Servicio:</label>
        <input type="text" name="servicio" value="{{ old('servicio', $empleado->servicio) }}" required class="form-control form-control-sm" style="width: 200px">
    </div>
    
    <div class="mb-1">
        <label>Teléfono:</label>
        <input type="text" name="telefono" value="{{ old('telefono', $empleado->telefono) }}" required class="form-control form-control-sm" style="width: 200px">
    </div>
    
    <div class="mb-1">
        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email', $empleado->email) }}" required class="form-control form-control-sm">
    </div>
    <div class="mb-1">
        <label>Login:</label>
        <input type="text" name="login" value="{{ old('login', $empleado->login) }}" required class="form-control form-control-sm" style="width: 200px">
    </div>
    
    <div class="mb-2">
        <label>Contraseña:</label>
        <input type="text" name="password" value="{{ old('password', $empleado->password) }}" required class="form-control form-control-sm" style="width: 200px">
    </div>

    <button type="submit" class="btn btn-aceptar btn-sm mb-1">Actualizar</button>
</form>

<a href="{{ route('empleados.index') }}" class="btn btn-volver btn-sm">Volver al listado de empleados</a>
@endsection
