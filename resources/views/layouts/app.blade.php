<!DOCTYPE html>
<html>
    <head>
        <title>@yield('title', 'Sistema de Vías Venosas')</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
        <style>

        </style>
    </head>
    <body>
        {{--HEADER--}}
        <nav class="navbar navbar-expand-lg navbar-dark">
            <div class="container-fluid p-1 px-lg-4 d-flex justify-content-between align-items-center">

                <div>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarContent">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0 flex-column flex-lg-row">
                            <li class="nav-item"><a class="nav-link" href="{{ route('agenda.index') }}">Agenda</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('intervenciones.index') }}">Intervenciones</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('peticiones.index') }}">Peticiones</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('pacientes.index') }}">Pacientes</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('empleados.index') }}">Empleados</a></li>
                        </ul>
                    </div>
                </div>

                <div>
                    <a href="" class="btn btn-outline-light">Login</a>
                </div>

            </div>
        </nav>

        {{--CUERPO--}}
        <main>
            <div class="container-fluid p-1 p-lg-4">
                @yield('content')
            </div>
        </main>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </body>
</html>
