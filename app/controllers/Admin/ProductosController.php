<?php
namespace App\Controllers\Admin;

use Core\Controller;
use App\Models\Admin\Categorias;
use App\Models\Admin\Productos;
use PDOException;

class ProductosController extends Controller
{
    protected $categoriamodel;
    protected $productomodel;

    public function __construct()
    {
        parent::__construct();
        // inicializa el modelo de categoria para poder usarla
        $this->categoriamodel = new Categorias();
        $this->productomodel = new Productos();
    }

    public function index()
    {
        $productos = $this->productomodel->buscar();

        $this->view('admin/productos/index', [
            'isAdmin' => true,
            'module' => 'admin',
            'pageTitle' => 'Productos',                                                                                                                                                                                                                                                                                                                                     
            'productos' => $productos
        ]);
        exit;
    }

    public function nuevo()
    {
        $categorias = $this->categoriamodel->categorias_select();

        $this->view('admin/productos/nuevo', [
            'isAdmin' => true,
            'module' => 'admin',
            'pageTitle' => 'Nuevo Producto',
            'categorias' => $categorias
        ]);
        exit;
    }

    public function editar($id)
    {
        $producto = $this->productomodel->ver((int)$id);

        if (!$producto) {
            $_SESSION['flash_error'] = 'No se encontró el producto solicitado';
            header('Location: ' . BASE_URL . '/admin/productos');
            exit;
        }

        $categorias = $this->categoriamodel->categorias_select();

        $this->view('admin/productos/editar', [
            'isAdmin' => true,
            'module' => 'admin',
            'pageTitle' => 'Editar Producto',
            'categorias' => $categorias,
            'producto' => $producto
        ]);
        exit;
    }

    public function guardar()
    {
        $data = $_POST;
        $guardado = false;

        if (
            !empty($data['categoria']) &&
            !empty($data['codigo']) &&
            !empty($data['nombre']) &&
            isset($data['precio']) &&
            isset($data['stock'])
        ) {
            $data['categoria'] = (int)$data['categoria'];
            $data['codigo'] = trim($data['codigo']);
            $data['nombre'] = trim($data['nombre']);
            $data['descripcion'] = trim($data['descripcion'] ?? '');
            $data['precio'] = (float)$data['precio'];
            $data['stock'] = (int)$data['stock'];

            try {
                $resultado = $this->productomodel->registrar($data);

                if ($resultado) {
                    $guardado = true;
                    $_SESSION['flash_success'] = 'Producto registrado correctamente';
                } else {
                    $_SESSION['flash_error'] = 'Error al registrar el producto';
                }
            } catch (PDOException $e) {
                if ($e->getCode() === '23000' && (int)($e->errorInfo[1] ?? 0) === 1062) {
                    $_SESSION['flash_error'] = 'El código SKU ya está registrado. Ingresa uno diferente.';
                } else {
                    error_log($e->getMessage());
                    $_SESSION['flash_error'] = 'No se pudo registrar el producto. Inténtalo nuevamente.';
                }
            }
        } else {
            $_SESSION['flash_error'] = 'Faltan datos para registrar el producto';
        }

        $destino = $guardado ? '/admin/productos' : '/admin/productos/nuevo';
        header('Location: ' . BASE_URL . $destino);
        exit;
    }

    public function actualizar()
    {
        $datosFormulario = array_filter($_POST, 'is_scalar');
        $data = $datosFormulario;
        $actualizado = false;
        $camposRequeridos = ['id', 'categoria', 'codigo', 'nombre', 'descripcion', 'precio', 'stock', 'estado'];
        $camposCompletos = true;

        foreach ($camposRequeridos as $campo) {
            if (!isset($data[$campo])) {
                $camposCompletos = false;
                break;
            }

            $data[$campo] = trim((string)$data[$campo]);
            if ($data[$campo] === '') {
                $camposCompletos = false;
                break;
            }
        }

        $idValido = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT) !== false &&
            (int)$data['id'] > 0;
        $categoriaValida = filter_var($data['categoria'] ?? null, FILTER_VALIDATE_INT) !== false &&
            (int)$data['categoria'] > 0;
        $precioValido = isset($data['precio']) && is_numeric($data['precio']) &&
            is_finite((float)$data['precio']) && (float)$data['precio'] >= 0;
        $stockValido = filter_var($data['stock'] ?? null, FILTER_VALIDATE_INT) !== false &&
            (int)$data['stock'] >= 0;
        $estadoValido = in_array((string)($data['estado'] ?? ''), ['0', '1'], true);

        if ($camposCompletos && $idValido && $categoriaValida && $precioValido && $stockValido && $estadoValido) {
            $data['id'] = (int)$data['id'];
            $data['categoria'] = (int)$data['categoria'];
            $data['codigo'] = trim($data['codigo']);
            $data['nombre'] = trim($data['nombre']);
            $data['descripcion'] = trim($data['descripcion'] ?? '');
            $data['precio'] = (float)$data['precio'];
            $data['stock'] = (int)$data['stock'];
            $data['estado'] = (int)$data['estado'];

            try {
                $actualizado = $this->productomodel->actualizar($data);
                if ($actualizado) {
                    $_SESSION['flash_success'] = 'Producto actualizado correctamente';
                } else {
                    $_SESSION['flash_error'] = 'No se pudo actualizar el producto';
                }
            } catch (PDOException $e) {
                if ($e->getCode() === '23000' && (int)($e->errorInfo[1] ?? 0) === 1062) {
                    $_SESSION['flash_error'] = 'El código SKU ya está registrado. Ingresa uno diferente.';
                } else {
                    error_log($e->getMessage());
                    $_SESSION['flash_error'] = 'No se pudo actualizar el producto. Inténtalo nuevamente.';
                }
            }
        } else {
            $_SESSION['flash_error'] = 'Faltan datos o son inválidos para actualizar el producto';
        }

        if ($actualizado) {
            header('Location: ' . BASE_URL . '/admin/productos');
            exit;
        }

        $datos_2 = [
            'id' => $datosFormulario['id'] ?? '',
            'categoria_id' => $datosFormulario['categoria'] ?? '',
            'codigo_sku' => $datosFormulario['codigo'] ?? '',
            'nombre' => $datosFormulario['nombre'] ?? '',
            'descripcion' => $datosFormulario['descripcion'] ?? '',
            'precio_venta' => $datosFormulario['precio'] ?? '',
            'stock_actual' => $datosFormulario['stock'] ?? '',
            'activo' => $datosFormulario['estado'] ?? ''
        ];
        $categorias = $this->categoriamodel->categorias_select();

        $this->view('admin/productos/editar', [
            'isAdmin' => true,
            'module' => 'admin',
            'pageTitle' => 'Editar Producto',
            'categorias' => $categorias,
            'producto' => $datos_2
        ]);
        exit;
    }

    public function eliminar($id)
    {
        $detalle_ventas = $this->ventamodel->ver_detalle_ventas_Id_producto($id);
        if ($detalle_ventas) {
            $_SESSION['flash_error'] = 'No se puede eliminar el producto porque tiene ventas asociadas';
            header('Location: ' . BASE_URL . '/admin/productos');
            exit;
        } else {
            $eliminar = $this->productomodel->eliminar($id);
            if ($eliminar) {
                $_SESSION['flash_success'] = 'Producto eliminado correctamente';
            } else {
                $_SESSION['flash_error'] = 'Error al eliminar el producto';
            }

            header('Location: ' . BASE_URL . '/admin/productos');
            exit;
        }
    }
}
