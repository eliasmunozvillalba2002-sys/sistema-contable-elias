<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Login - Sistema Académico</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        /* Estilos solo para la página de Login */
        body {
            background-color: #f0f4f8;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .login-card {
            max-width: 450px;
            width: 100%;
        }
    </style>
</head>
<body>

    {{-- 
      Usamos la clase 'card-form-modern' de app.css 
      para que el login se vea IGUAL que los otros formularios
    --}}
    <div class="card-form-modern login-card">
        
        <h2 class="form-title">
            <i class="fas fa-graduation-cap text-primary"></i>
            Sistema Académico
        </h2>
        <div class="form-separator"></div>

        <form method="POST" action="{{ route('validarLogin') }}">
            @csrf

            <div class="mb-3">
                <label for="usuario" class="form-label">Usuario</label>
                <input type="text" id="usuario" name="usuario" class="form-control" value="{{ old('usuario') }}" required autofocus>
            </div>

            <div class="mb-3">
                <label for="clave" class="form-label">Contraseña</label>
                <input type="password" id="clave" name="clave" class="form-control" required>
            </div>

            @if ($errors->has('login'))
                <div class="alert alert-danger text-center p-2">
                    {{ $errors->first('login') }}
                </div>
            @endif

            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-primary btn-lg fw-bold">
                    <i class="fas fa-sign-in-alt"></i> Ingresar
                </button>
            </div>
        </form>
    </div>

</body>
</html>