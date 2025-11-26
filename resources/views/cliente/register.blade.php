<!doctype html>
<html lang="es">
<head>
    <title>Registro Cliente | Silvia Peluquería</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets/estilos.css') }}">

    <style>
        body {
            background-color: #1a1a1a;
            background-image: url('{{ asset('images/fondo.jpg') }}');
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-position: center center;
            min-height: 100vh;
        }

        .register-section {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 0;
        }

        .register-container {
            background-color: rgba(0, 0, 0, 0.85);
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.8);
            padding: 3rem 2rem;
            max-width: 500px;
            width: 90%;
            margin: auto;
        }

        .text-custom-gold { color: #d1b066; }
        .text-light-subtle { color: #aaa !important; }

        .form-control-dark {
            background-color: #222;
            border: 1px solid #444;
            color: #fff !important;
            caret-color: #d1b066;
        }

        .form-control-dark::placeholder {
            color: #bbb;
            opacity: 1;
        }

        .form-control-dark:focus {
            background-color: #222;
            border-color: #d1b066;
            box-shadow: 0 0 0 0.25rem rgba(209, 176, 102, 0.25);
        }

        .btn-gold {
            background-color: #d1b066;
            border-color: #d1b066;
            color: #1a1a1a;
            font-weight: bold;
            padding: 10px 0;
            letter-spacing: 1.5px;
        }

        .btn-gold:hover {
            background-color: #c09f58;
            border-color: #c09f58;
        }
    </style>
</head>

<body>
<section class="register-section">
    <div class="register-container text-white">
        <div class="text-center mb-4">
            <img src="{{ asset('images/logo.jpg') }}" class="img-fluid" style="max-width: 100px; border-radius: 50%;" alt="Logo">
            <h4 class="mt-3 text-light-subtle">Crea tu cuenta en</h4>
            <h2 class="text-custom-gold mb-4">Silvia Peluquería</h2>
        </div>

        <form method="POST" action="{{ route('cliente.register') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label text-light-subtle" for="nombres">Nombres</label>
                <input type="text" name="nombres" id="nombres" class="form-control form-control-dark" required>
            </div>

            <div class="mb-3">
                <label class="form-label text-light-subtle" for="apellidos">Apellidos</label>
                <input type="text" name="apellidos" id="apellidos" class="form-control form-control-dark" required>
            </div>

            <div class="mb-3">
                <label class="form-label text-light-subtle" for="correo">Correo electrónico</label>
                <input type="email" name="correo" id="correo" class="form-control form-control-dark" required>
            </div>

            <div class="mb-3">
                <label class="form-label text-light-subtle" for="celular">Celular</label>
                <input type="text" name="celular" id="celular" class="form-control form-control-dark" required>
            </div>

            <div class="mb-3">
                <label class="form-label text-light-subtle" for="password">Contraseña</label>
                <input type="password" name="password" id="password" class="form-control form-control-dark" required>
            </div>

            <div class="mb-3">
                <label class="form-label text-light-subtle" for="password_confirmation">Confirmar contraseña</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control form-control-dark" required>
            </div>

            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-gold">REGISTRARME</button>
            </div>

            <div class="text-center mt-4">
                <p class="text-light-subtle mb-1">¿Ya tienes cuenta?</p>
                <a href="{{ route('cliente.login') }}" class="text-custom-gold fw-bold">Inicia sesión</a>
            </div>
        </form>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>