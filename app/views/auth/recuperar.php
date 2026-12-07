<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recuperar contraseña - SIGI</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <?php
    $ruta_favicon = !empty($datosSistema['favicon'])
        ? BASE_URL . '/images/' . $datosSistema['favicon']
        : BASE_URL . '/img/favicon.ico';
    $ruta_logo = !empty($datosSistema['logo'])
        ? BASE_URL . '/images/' . $datosSistema['logo']
        : BASE_URL . '/img/logo_completo.png';
    $rawColor = $datosSistema['color_correo'] ?? '#062758';
    ?>
    <link rel="icon" type="image/x-icon" href="<?= htmlspecialchars($ruta_favicon, ENT_QUOTES, 'UTF-8') ?>">
    <style>
        body {
            min-height: 100vh;
        }

        .login-container {
            min-height: 100vh;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0, 0, 0, .15);
        }

        .logo {
            width: 200px;
            margin-bottom: 10px;
        }
    </style>
</head>

<body style="background-color: <?= htmlspecialchars($rawColor, ENT_QUOTES, 'UTF-8') ?>;">
    <div class="container d-flex align-items-center justify-content-center login-container">
        <div class="col-md-6 col-lg-6">
            <div class="card p-4">
                <div class="text-center">
                    <img src="<?= htmlspecialchars($ruta_logo, ENT_QUOTES, 'UTF-8') ?>" alt="Logo SISVENTAS" class="logo">
                    <h4 class="mb-2"><?= htmlspecialchars($datosSistema['nombre_corto'], ENT_QUOTES, 'UTF-8') ?></h4>
                    <p class="text-muted mb-4">Sistema de Ventas</p>
                    <p>Recuperar contraseña</p>
                </div>

                <?php if (!empty($_SESSION['flash_success'])): ?>
                    <div class="alert alert-success alert-dismissible">
                        <?= htmlspecialchars((string) $_SESSION['flash_success'], ENT_QUOTES, 'UTF-8') ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <?php unset($_SESSION['flash_success']); ?>
                <?php endif; ?>

                <?php if (!empty($_SESSION['flash_error'])): ?>
                    <div class="alert alert-danger alert-dismissible">
                        <?= htmlspecialchars((string) $_SESSION['flash_error'], ENT_QUOTES, 'UTF-8') ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <?php unset($_SESSION['flash_error']); ?>
                <?php endif; ?>

                <form id="formRecuperar" action="<?= BASE_URL ?>/enviarRecuperacion" method="POST">
                    <div class="form-group">
                        <label for="email">Correo</label>
                        <input type="email"
                            name="email"
                            id="email"
                            class="form-control"
                            placeholder="Ingrese su correo"
                            autocomplete="email"
                            required
                            autofocus>
                    </div>

                    <p class="text-muted">Si el correo está asociado a una cuenta activa, recibirás un enlace para crear una nueva contraseña.</p>
                    <button type="submit" class="btn btn-primary btn-block">Enviar enlace de recuperación</button>
                    <a href="<?= BASE_URL ?>/login" class="btn btn-link btn-block">Volver al inicio de sesión</a>
                </form>
            </div>
        </div>
    </div>
    <!-- jQuery slim = ok (no Ajax requerido aquí) -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Evitar doble envío
        (function() {
            const form = document.getElementById('formRecuperar');
            form.addEventListener('submit', function(e) {
                const btn = form.querySelector('button[type="submit"]');
                btn.disabled = true;
                btn.textContent = 'Enviando...';
            });
        })();
    </script>
</body>

</html>