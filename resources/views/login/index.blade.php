<!DOCTYPE html>
<html>
    <head>
        <title>Login</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
    </head>

    <body class="d-flex justify-content-center align-items-center vh-100 bg-dark bg-opacity-50">

        <div class="card shadow p-4 login-card" style="width: 300px">
            <h4 class="text-center mb-3">Iniciar sesión</h4>

            <form method="POST" action="{{ route('login.autentificar') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Usuario</label>
                    <input type="text" name="usuario" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Rol</label>
                    <select name="rol" class="form-select">
                        <option value="enfermero">Enfermero</option>
                        <option value="medico">Médico</option>
                        <option value="otro">Otro</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-login w-100">Entrar</button>
            </form>
        </div>

    </body>
</html>
