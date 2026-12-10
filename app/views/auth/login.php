<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - SIGI</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <?php
    $ruta_favicon = !empty($datosSistema['favicon'])
        ? BASE_URL . '/images/' . $datosSistema['favicon']
        : BASE_URL . '/img/favicon.ico';
    $ruta_logo = !empty($datosSistema['logo'])
        ? BASE_URL . '/images/' . $datosSistema['logo']
        : BASE_URL . '/img/logo_completo.png';
    $ruta_fondo = BASE_URL . '/LOGOSIGI.jpg';
    ?>
    <link rel="icon" type="image/x-icon" href="<?= htmlspecialchars($ruta_favicon, ENT_QUOTES, 'UTF-8') ?>">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            color: #17243b;
            background-color: #061b49;
            background-image: linear-gradient(90deg, rgba(3, 18, 54, 0.2), rgba(3, 18, 54, 0.38)),
                url("<?= htmlspecialchars($ruta_fondo, ENT_QUOTES, 'UTF-8') ?>");
            background-position: center;
            background-size: cover;
            background-attachment: fixed;
        }

        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 48px clamp(24px, 10vw, 150px);
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            padding: 44px;
            border: 1px solid rgba(255, 255, 255, 0.75);
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.97);
            box-shadow: 0 24px 70px rgba(2, 15, 48, 0.32);
        }

        .logo {
            display: block;
            width: auto;
            max-width: 180px;
            height: 48px;
            margin: 0 auto 30px;
            object-fit: contain;
        }

        .login-eyebrow {
            margin-bottom: 10px;
            color: #2864c5;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .login-title {
            margin-bottom: 8px;
            color: #14213a;
            font-size: 1.8rem;
            font-weight: 700;
        }

        .login-subtitle {
            margin-bottom: 30px;
            color: #718096;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            margin-bottom: 8px;
            color: #33415c;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .login-card .form-control,
        .login-card .input-group-text {
            height: 48px;
            border-color: #e2e8f0;
            background-color: #f8fafd;
        }

        .login-card .form-control {
            color: #17243b;
        }

        .login-card .form-control::placeholder {
            color: #9aa6b8;
        }

        .login-card .form-control:focus {
            border-color: #4b83dc;
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(56, 117, 216, 0.12);
        }

        .login-card .input-group-text {
            color: #72819a;
        }

        .login-card .input-group-append .input-group-text {
            cursor: pointer;
        }

        .login-button {
            min-height: 48px;
            margin-top: 4px;
            border: 0;
            border-radius: 8px;
            background: linear-gradient(110deg, #1555b7, #2678dc);
            box-shadow: 0 8px 18px rgba(32, 99, 194, 0.22);
            font-weight: 600;
            letter-spacing: 0.01em;
            transition: box-shadow 0.2s ease, transform 0.2s ease;
        }

        .login-button:hover,
        .login-button:focus {
            background: linear-gradient(110deg, #12499f, #206bc7);
            box-shadow: 0 10px 22px rgba(32, 99, 194, 0.3);
            transform: translateY(-1px);
        }

        .login-help {
            margin: 24px 0 0;
            font-size: 0.9rem;
        }

        .login-help a {
            color: #2864c5;
            font-weight: 600;
            text-decoration: none;
        }

        .login-help a:hover {
            text-decoration: underline;
        }

        .login-security {
            margin-top: 28px;
            padding-top: 18px;
            border-top: 1px solid #edf0f5;
            color: #8692a5;
            font-size: 0.78rem;
            text-align: center;
        }

        @media (min-width: 1680px) {
            .login-card {
                transform: translateX(-2in);
            }
        }

        @media (max-width: 575.98px) {
            body {
                background-position: 35% center;
                background-attachment: scroll;
            }

            .login-container {
                justify-content: center;
                padding: 24px 18px;
            }

            .login-card {
                padding: 32px 24px;
                border-radius: 16px;
            }

            .logo {
                margin-bottom: 24px;
            }
        }
    </style>
</head>

<body>
    <main class="login-container">
        <section class="login-card" aria-labelledby="login-title">
            <img src="<?= htmlspecialchars($ruta_logo, ENT_QUOTES, 'UTF-8') ?>" alt="Logo <?= htmlspecialchars($datosSistema['nombre_corto'], ENT_QUOTES, 'UTF-8') ?>" class="logo">
            <div class="text-center">
                <p class="login-eyebrow">Sistema de Gestión Institucional</p>
                <h1 class="login-title" id="login-title">Bienvenido</h1>
                <p class="login-subtitle">Ingresa tus credenciales para continuar en <?= htmlspecialchars($datosSistema['nombre_corto'], ENT_QUOTES, 'UTF-8') ?>.</p>
            </div>
                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger">Credenciales incorrectas</div>
                <?php endif; ?>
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
                <form action="<?= BASE_URL ?>/login/acceder" method="post">
                    <div class="form-group">
                        <label for="correo">Correo</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="far fa-envelope" aria-hidden="true"></i></span>
                            </div>
                            <input type="email" name="correo" id="correo" class="form-control" placeholder="nombre@institucion.edu" autocomplete="username" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="password">Contraseña</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-lock" aria-hidden="true"></i></span>
                            </div>
                            <input type="password" name="password" id="password" class="form-control" placeholder="Ingresa tu contraseña" autocomplete="current-password" required>
                            <div class="input-group-append">
                                <button type="button" class="input-group-text border-left-0" id="togglePassword" aria-label="Mostrar contraseña" aria-pressed="false">
                                    <i class="fas fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block login-button">Iniciar sesión</button>
                </form>
                <p class="login-help text-center">
                    <a href="<?= BASE_URL ?>/recuperar">¿Olvidaste tu contraseña?</a>
                </p>
                <div class="login-security"><i class="fas fa-shield-alt mr-1" aria-hidden="true"></i> Acceso seguro a la plataforma SIGI</div>
        </section>
    </main>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.querySelector('#togglePassword');
            const password = document.querySelector('#password');
            const icon = togglePassword.querySelector('i');

            togglePassword.addEventListener('click', function() {
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                togglePassword.setAttribute('aria-pressed', type === 'text' ? 'true' : 'false');
                togglePassword.setAttribute('aria-label', type === 'text' ? 'Ocultar contraseña' : 'Mostrar contraseña');
                icon.classList.toggle('fa-eye');
                icon.classList.toggle('fa-eye-slash');
            });
        });
    </script>
</body>

</html>