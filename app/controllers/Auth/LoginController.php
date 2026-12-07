<?php

namespace App\Controllers\Auth;

//require_once __DIR__ . '/../../../app/models/Sigi/DatosInstitucionales.php';
require_once __DIR__ . '/../../../vendor/autoload.php';

use Core\Controller;
use App\Models\Admin\Usuarios;
use App\Utils\Mailer;
use PDO;

class LoginController extends Controller
{
    protected $usuariosModel;

    public function __construct()
    {
        parent::__construct();
        $this->usuariosModel = new Usuarios();
    }
    /* Formulario */
    public function index()
    {
        //$datosSistema = $this->objDatosSistema->buscar();
        $this->view('auth/login', [
            'datosSistema' => $this->datosSistema(),
            'pageTitle' => 'Iniciar Sesión',
            'module'    => 'auth'
        ]);
    }

    /* POST credenciales */
    public function acceder()
    {

        $correo  = $_POST['correo'] ?? '';
        $pass = $_POST['password'] ?? '';

        $db = (new \Core\Model())->getDB();

        $sql = "SELECT * FROM usuarios WHERE email = :correo AND activo = 1 LIMIT 1";
        $stmt = $db->prepare($sql);
        $stmt->execute([':correo' => $correo]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);



        if ($user && password_verify($pass, $user['password_hash'])) {
            //guardamos el registro de session
            $llave = bin2hex(random_bytes(5));
            $token = password_hash($llave, PASSWORD_DEFAULT);

            $sql = "INSERT INTO sesiones (usuario_id, token, ip_address, user_agent, fecha_expiracion) VALUES (?, ?, ?, ?, ?)";
            $stmt = $db->prepare($sql);
            $stmt->execute([$user['id'], $llave, $_SERVER['REMOTE_ADDR'], $_SERVER['HTTP_USER_AGENT'], date('Y-m-d H:i:s', strtotime('+4 hour'))]);

            $user['id_session'] = $db->lastInsertId();
            $user['token'] = $token;

            \Core\Auth::login($user);               // ← guarda sigi_user_id y sigi_user_name

            // --- CARGAR PERMISOS DEL USUARIO Y SETEAR MODULO/ROL ACTIVO ---
            $sql = "SELECT rol_id
                FROM usuarios
                WHERE id = ? ORDER BY rol_id DESC";
            $stmt = $db->prepare($sql);
            $stmt->execute([$user['id']]);
            $_SESSION['permisos_usuario'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if ($user['rol_id'] == 1) {
                header('Location: ' . BASE_URL . '/admin');  // ← redirige a dashboard
            }elseif ($user['rol_id'] == 2) {
                header('Location: ' . BASE_URL . '/tienda');  // ← redirige a dashboard
            }
            
            exit;                                   // ← imprescindible
        }

        header('Location: ' . BASE_URL . '/login?error=1');
        exit;
    }
    public function salir()
    {
        \Core\Auth::logout();
        header('Location: ' . BASE_URL . '/login');
        exit;
    }



    public function recuperar()
    {
        $this->view('auth/recuperar', [
            'datosSistema' => $this->datosSistema(),
            'pageTitle' => 'Recuperar contraseña'
        ]);
    }

    public function resetPassword()
    {
        if (!\Core\Auth::user()) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
        $back = $_GET['back'];
        if ($back == '') {
            $back = "/intranet";
        }
        $id_user = base64_decode($_GET['data']);
        if (is_numeric($id_user)) {
            $user = $this->objDocente->find($id_user);
            if (!$user) {
                // Para no revelar existencia del usuario, damos siempre OK
                $_SESSION['flash_error'] = 'Error, Fallo al buscar Usuario';
                header('Location: ' . BASE_URL . $back);
                exit;
            }
            // token 24 chars (cabe en VARCHAR(30))
            $token = bin2hex(random_bytes(12));
            $okTok = $this->objDocente->setResetToken((int)$user['id'], $token);
            if (!$okTok) { // si no tocó filas, algo va mal
                $_SESSION['flash_error'] = 'No se pudo generar el token de recuperación.';
                header('Location: ' . BASE_URL . $back);
                exit;
            }
            $cfg = $this->objDatosSistema->buscar();
            $datosIes = $this->objDatosIes->buscar();
            $data = base64_encode($user['id']);
            $resetUrl = BASE_URL . '/restablecer?data=' . $data . '&token=' . urlencode($token);
            // Plantilla simple (puedes llevarla a una vista)
            if ($cfg['logo'] != '') {
                $ruta_logo = BASE_URL . '/images/' . $cfg['logo'];
            } else {
                $ruta_logo = BASE_URL . '/img/logo_completo.png';
            }
            $html = $this->objDatosSistema->sigi_email_template([
                'brand'     => 'SIGI ' . $cfg['nombre_corto'],
                'logo'      => $ruta_logo,
                'primary'   => htmlspecialchars($cfg['color_correo'] ?: '#062758ff'), // celeste
                'title'     => 'Recuperación de contraseña',
                'intro'     => 'Hola ' . $user['apellidos_nombres'] . ', recibimos una solicitud para restablecer tu contraseña.',
                'body_html' => 'Haz clic en el botón para crear una nueva contraseña.',
                'cta_text'  => 'Restablecer contraseña',
                'cta_url'   => $resetUrl,
                'note'      => 'Si no solicitaste este cambio, ignora este mensaje. Tu cuenta se mantendrá segura.',
                'address'   => $datosIes['direccion'],
                'preheader' => 'Crea una nueva contraseña para tu cuenta SIGI',
            ]);
            $alt = "Recuperación de contraseña\n\n" .
                "Abre este enlace para restablecerla: {$resetUrl}\n\n" .
                "Si no solicitaste este cambio, ignora este mensaje.";

            $mail = new Mailer();
            $res = $mail->send($user['correo'], $user['apellidos_nombres'], 'Restablecer contraseña', $html, $alt);

            $_SESSION['flash_success'] = 'se envió un correo con instrucciones.' . $res['error'];
            header('Location: ' . BASE_URL . $back);
            exit;
        }
    }

    public function enviarRecuperacion()
    {
        $email = strtolower(trim($_POST['email'] ?? ''));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['flash_error'] = 'Ingrese un correo válido.';
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }

        $user = $this->usuariosModel->buscarActivoPorEmail($email);
        if ($user) {
            $token = (string) time() . bin2hex(random_bytes(10));

            if (!$this->usuariosModel->guardarTokenRecuperacion((int) $user['id'], $token)) {
                error_log('No se pudo guardar el token de recuperación de contraseña.');
                $_SESSION['flash_error'] = 'No se pudo procesar la solicitud. Inténtalo más tarde.';
                header('Location: ' . BASE_URL . '/recuperar');
                exit;
            }

            $data = base64_encode((string) $user['id']);
            $resetUrl = BASE_URL . '/restablecer?data=' . urlencode($data) . '&token=' . urlencode($token);
            $nombre = trim($user['nombre'] . ' ' . $user['apellidos']);
            $safeNombre = htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8');
            $safeUrl = htmlspecialchars($resetUrl, ENT_QUOTES, 'UTF-8');
            $html = '<p>Hola ' . $safeNombre . ',</p>'
                . '<p>Recibimos una solicitud para restablecer la contraseña de tu cuenta.</p>'
                . '<p><a href="' . $safeUrl . '">Restablecer contraseña</a></p>'
                . '<p>El enlace vence en una hora. Si no solicitaste este cambio, ignora este mensaje.</p>';
            $alt = "Hola {$nombre},\n\n"
                . "Restablece tu contraseña en este enlace (vence en una hora):\n{$resetUrl}\n\n"
                . 'Si no solicitaste este cambio, ignora este mensaje.';

            $result = Mailer::send($user['email'], $nombre, 'Restablecer contraseña', $html, $alt);
            if (!$result['ok']) {
                if (!$this->usuariosModel->limpiarTokenRecuperacion((int) $user['id'], $token)) {
                    error_log('No se pudo limpiar el token de recuperación después de fallar el envío.');
                }
                error_log('No se pudo enviar el correo de recuperación: ' . $result['error']);
            }
        }

        $_SESSION['flash_success'] = 'Si el correo corresponde a una cuenta activa, recibirás instrucciones para restablecer tu contraseña.';
        header('Location: ' . BASE_URL . '/recuperar');
        exit;
    }

    public function restablecer()
    {
        $token = trim($_GET['token'] ?? '');
        $data = trim($_GET['data'] ?? '');
        $id_user = $this->idDesdeData($data);

        if ($id_user === null || !$this->tokenEsValido($token)) {
            $_SESSION['flash_error'] = 'Token inválido.';
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }

        $user = $this->usuariosModel->buscarUsuarioConTokenRecuperacion($id_user);
        if (!$user || !hash_equals((string) $user['token_password'], $token)) {
            $_SESSION['flash_error'] = 'Token inválido o ya utilizado.';
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }

        if (!$this->tokenNoHaVencido($token)) {
            $this->usuariosModel->limpiarTokenRecuperacion($id_user, $token);
            $_SESSION['flash_error'] = 'El enlace venció. Solicita uno nuevo.';
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }

        $this->view('auth/restablecer', [
            'datosSistema' => $this->datosSistema(),
            'token' => $token,
            'data' => $data,
            'usuario' => $user,
            'pageTitle' => 'Nueva contraseña'
        ]);
    }

    public function guardarNuevaPassword()
    {
        $token = trim($_POST['token'] ?? '');
        $data = trim($_POST['data'] ?? '');
        $id_user = $this->idDesdeData($data);
        $pass1 = trim($_POST['password'] ?? '');
        $pass2 = trim($_POST['password_confirm'] ?? '');

        if ($id_user === null || !$this->tokenEsValido($token) || $pass1 === '' || $pass2 === '' || $pass1 !== $pass2) {
            $_SESSION['flash_error'] = 'Revise la contraseña y la confirmación.';
            header('Location: ' . BASE_URL . '/restablecer?data=' . $data . '&token=' . urlencode($token));
            exit;
        }

        $user = $this->usuariosModel->buscarUsuarioConTokenRecuperacion($id_user);
        if (!$user || !hash_equals((string) $user['token_password'], $token)) {
            $_SESSION['flash_error'] = 'Token inválido o ya utilizado.';
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }

        if (!$this->tokenNoHaVencido($token)) {
            $this->usuariosModel->limpiarTokenRecuperacion($id_user, $token);
            $_SESSION['flash_error'] = 'El enlace venció. Solicita uno nuevo.';
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }

        if (strlen($pass1) < 8 || !preg_match('/[A-Z]/', $pass1) || !preg_match('/[0-9]/', $pass1) || !preg_match('/[\W]/', $pass1)) {
            $_SESSION['flash_error'] = 'La contraseña debe tener 8 caracteres, una mayúscula, un número y un símbolo.';
            header('Location: ' . BASE_URL . '/restablecer?data=' . $data . '&token=' . urlencode($token));
            exit;
        }

        $hash = password_hash($pass1, PASSWORD_DEFAULT);
        if (!$this->usuariosModel->actualizarPasswordConToken($id_user, $token, $hash)) {
            $_SESSION['flash_error'] = 'No se pudo actualizar la contraseña. Solicita un nuevo enlace.';
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }

        $_SESSION['flash_success'] = 'Contraseña actualizada. Ahora puedes iniciar sesión.';
        header('Location: ' . BASE_URL . '/login');
        exit;
    }

    private function datosSistema(): array
    {
        return [
            'color_correo' => '#062758',
            'logo' => '',
            'favicon' => '',
            'nombre_corto' => 'SISVENTAS'
        ];
    }

    private function idDesdeData(string $data): ?int
    {
        $id = base64_decode($data, true);
        if ($id === false || !ctype_digit($id) || (int) $id < 1) {
            return null;
        }

        return (int) $id;
    }

    private function tokenEsValido(string $token): bool
    {
        return preg_match('/\A\d{10}[a-f0-9]{20}\z/', $token) === 1;
    }

    private function tokenNoHaVencido(string $token): bool
    {
        $createdAt = (int) substr($token, 0, 10);
        return $createdAt <= time() && $createdAt >= time() - 3600;
    }
}
