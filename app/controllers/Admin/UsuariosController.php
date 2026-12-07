<?php
namespace App\Controllers\Admin;

use Core\Controller;
use App\Models\Admin\Usuarios;
use PDOException;

class UsuariosController extends Controller
{
    protected $usuarioModel;

    public function __construct()
    {
        parent::__construct();
        $this->usuarioModel = new Usuarios();
    }

    public function index()
    {
        $usuarios = $this->usuarioModel->buscar();

        $this->view('admin/usuarios/index', [
            'isAdmin' => true,
            'module' => 'admin',
            'pageTitle' => 'Usuarios',
            'usuarios' => $usuarios
        ]);
        exit;
    }

    public function nuevo()
    {
        $roles = $this->usuarioModel->roles();

        $this->view('admin/usuarios/nuevo', [
            'isAdmin' => true,
            'module' => 'admin',
            'pageTitle' => 'Nuevo Usuario',
            'roles' => $roles,
            'usuario' => []
        ]);
        exit;
    }

    public function editar($id)
    {
        $usuario = $this->usuarioModel->ver((int)$id);

        if (!$usuario) {
            $_SESSION['flash_error'] = 'No se encontró el usuario solicitado';
            header('Location: ' . BASE_URL . '/admin/usuarios');
            exit;
        }

        $this->view('admin/usuarios/editar', [
            'isAdmin' => true,
            'module' => 'admin',
            'pageTitle' => 'Editar Usuario',
            'roles' => $this->usuarioModel->roles(),
            'usuario' => $usuario
        ]);
        exit;
    }

    public function guardar()
    {
        $data = $this->datosFormulario();
        $error = $this->validarDatos($data, true);

        if ($error !== null) {
            $_SESSION['flash_error'] = $error;
            $this->mostrarFormularioNuevo($data);
        }

        try {
            if ($this->usuarioModel->registrar($data)) {
                $_SESSION['flash_success'] = 'Usuario registrado correctamente';
            } else {
                $_SESSION['flash_error'] = 'No se pudo registrar el usuario';
                $this->mostrarFormularioNuevo($data);
            }
        } catch (PDOException $e) {
            if ($e->getCode() === '23000' && (int)($e->errorInfo[1] ?? 0) === 1062) {
                $_SESSION['flash_error'] = 'El correo ya está registrado';
            } else {
                error_log($e->getMessage());
                $_SESSION['flash_error'] = 'No se pudo registrar el usuario. Inténtalo nuevamente.';
            }
            $this->mostrarFormularioNuevo($data);
        }

        header('Location: ' . BASE_URL . '/admin/usuarios');
        exit;
    }

    public function actualizar()
    {
        $data = $this->datosFormulario();
        $data['id'] = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

        if ($data['id'] === false || $data['id'] < 1 || !$this->usuarioModel->ver($data['id'])) {
            $_SESSION['flash_error'] = 'No se encontró el usuario solicitado';
            header('Location: ' . BASE_URL . '/admin/usuarios');
            exit;
        }

        $error = $this->validarDatos($data, false);
        if ($error !== null) {
            $_SESSION['flash_error'] = $error;
            $this->mostrarFormularioEditar($data);
        }

        try {
            if ($this->usuarioModel->actualizar($data)) {
                $_SESSION['flash_success'] = 'Usuario actualizado correctamente';
                header('Location: ' . BASE_URL . '/admin/usuarios');
                exit;
            }

            $_SESSION['flash_error'] = 'No se pudo actualizar el usuario';
        } catch (PDOException $e) {
            if ($e->getCode() === '23000' && (int)($e->errorInfo[1] ?? 0) === 1062) {
                $_SESSION['flash_error'] = 'El correo ya está registrado';
            } else {
                error_log($e->getMessage());
                $_SESSION['flash_error'] = 'No se pudo actualizar el usuario. Inténtalo nuevamente.';
            }
        }

        $this->mostrarFormularioEditar($data);
    }

    public function eliminar($id)
    {
        $id = filter_var($id, FILTER_VALIDATE_INT);
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            $_SESSION['flash_error'] = 'La solicitud para eliminar al usuario no es válida';
        } elseif ($id === false || $id < 1) {
            $_SESSION['flash_error'] = 'El usuario solicitado no es válido';
        } elseif ((int)$id === (int)($_SESSION['user_id'] ?? 0)) {
            $_SESSION['flash_error'] = 'No puedes marcar tu propio usuario como eliminado';
        } else {
            try {
                if ($this->usuarioModel->eliminar((int)$id)) {
                    $_SESSION['flash_success'] = 'Usuario marcado como eliminado';
                } else {
                    $_SESSION['flash_error'] = 'No se encontró el usuario activo';
                }
            } catch (PDOException $e) {
                error_log($e->getMessage());
                $_SESSION['flash_error'] = 'No se pudo marcar el usuario como eliminado';
            }
        }

        header('Location: ' . BASE_URL . '/admin/usuarios');
        exit;
    }

    public function restaurar($id)
    {
        $id = filter_var($id, FILTER_VALIDATE_INT);
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            $_SESSION['flash_error'] = 'La solicitud para restaurar al usuario no es válida';
        } elseif ($id === false || $id < 1) {
            $_SESSION['flash_error'] = 'El usuario solicitado no es válido';
        } else {
            try {
                if ($this->usuarioModel->restaurar((int)$id)) {
                    $_SESSION['flash_success'] = 'Usuario restaurado correctamente';
                } else {
                    $_SESSION['flash_error'] = 'No se encontró un usuario eliminado para restaurar';
                }
            } catch (PDOException $e) {
                error_log($e->getMessage());
                $_SESSION['flash_error'] = 'No se pudo restaurar el usuario';
            }
        }

        header('Location: ' . BASE_URL . '/admin/usuarios');
        exit;
    }

    private function datosFormulario()
    {
        $campos = ['nombre', 'apellidos', 'email', 'telefono', 'password'];
        $data = [];
        foreach ($campos as $campo) {
            $valor = $_POST[$campo] ?? '';
            $data[$campo] = is_scalar($valor) ? (string)$valor : '';
            if ($campo !== 'password') {
                $data[$campo] = trim($data[$campo]);
            }
        }
        $data['rol_id'] = filter_var($_POST['rol_id'] ?? null, FILTER_VALIDATE_INT);

        return $data;
    }

    private function validarDatos(array $data, bool $requierePassword)
    {
        if ($data['nombre'] === '' || $data['apellidos'] === '' || $data['email'] === '') {
            return 'Completa los campos obligatorios';
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return 'Ingresa un correo electrónico válido';
        }
        if ($data['rol_id'] === false || $data['rol_id'] < 1 || !$this->usuarioModel->rolExiste($data['rol_id'])) {
            return 'Selecciona un rol válido';
        }
        if ($requierePassword && $data['password'] === '') {
            return 'La contraseña es obligatoria';
        }
        if ($data['password'] !== '' && strlen($data['password']) < 8) {
            return 'La contraseña debe tener al menos 8 caracteres';
        }

        return null;
    }

    private function mostrarFormularioNuevo(array $usuario)
    {
        $this->view('admin/usuarios/nuevo', [
            'isAdmin' => true,
            'module' => 'admin',
            'pageTitle' => 'Nuevo Usuario',
            'roles' => $this->usuarioModel->roles(),
            'usuario' => $usuario
        ]);
        exit;
    }

    private function mostrarFormularioEditar(array $data)
    {
        $usuario = $this->usuarioModel->ver((int)$data['id']);
        $usuario = array_merge($usuario, $data);
        $this->view('admin/usuarios/editar', [
            'isAdmin' => true,
            'module' => 'admin',
            'pageTitle' => 'Editar Usuario',
            'roles' => $this->usuarioModel->roles(),
            'usuario' => $usuario
        ]);
        exit;
    }
}