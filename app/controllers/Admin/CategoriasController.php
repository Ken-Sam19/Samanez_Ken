<?php
namespace App\Controllers\Admin;

use Core\Controller;

//Inluir los modelos necesarios
require_once __DIR__ . '/../../models/Admin/Categorias.php';

use App\Models\Admin\Categorias;

class CategoriasController extends Controller
{
    protected $categoriaModel;

    public function __construct()
    {
        parent::__construct();
        $this->categoriaModel = new Categorias();
    }
    public function index()
    {
        $this->view('admin/categorias/index', [
            'isAdmin'  => true,
            'module'    => 'admin',
            'pageTitle' => 'Categorías'
        ]);
        exit;
    }
    public function datatable(){
        header('Content-Type: application/json; charset=utf-8');
        $draw = isset($_GET['draw']) ? intval($_GET['draw']) : 1;
        $start = isset($_GET['start']) ? intval($_GET['start']) : 0;
        $length = isset($_GET['length']) ? intval($_GET['length']) : 10;
        $orderColumnIndex = isset($_GET['order'][0]['column']) ? intval($_GET['order'][0]['column']) : 0;
        $orderDir = isset($_GET['order'][0]['dir']) ? $_GET['order'][0]['dir'] : 'asc';

        $filters = [];
        $resultado = $this->categoriaModel->obtenerCategorias($start, $length, $orderColumnIndex, $orderDir, $filters);

        echo json_encode([
            'draw' => $draw,
            'recordsTotal' => $resultado['total'],
            'recordsFiltered' => $resultado['total'],
            'data' => $resultado['data']
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function nuevo()
    {
        $categorias = $this->categoriaModel->categorias_select();

        $this->view('admin/categorias/nuevo', [
            'isAdmin'  => true,
            'module'    => 'admin',
            'pageTitle' => 'Nueva Categoría',
            'categorias' => $categorias,
        ]);
        exit;
    }

    public function editar($id)
    {
        if (!\Core\Auth::esAdmin()) {
            http_response_code(403);
            $this->view('admin/categorias/editar', [
                'isAdmin' => true,
                'module' => 'admin',
                'pageTitle' => 'Editar Categoría',
                'categoria' => null
            ]);
            exit;
        }

        $categoria = $this->categoriaModel->buscarPorId($id);
        if (!$categoria) {
            $_SESSION['flash_error'] = 'No se encontró la categoría solicitada';
            header('Location: ' . BASE_URL . '/admin/categorias');
            exit;
        }

        $this->view('admin/categorias/editar', [
            'isAdmin' => true,
            'module' => 'admin',
            'pageTitle' => 'Editar Categoría',
            'categoria' => $categoria
        ]);
        exit;
    }

    public function guardar()
    {
        if (\Core\Auth::esAdmin()) {
            $data = [
                'id' => $_POST['id'] ?? null,
                'nombre' => trim($_POST['nombre'] ?? ''),
                'descripcion' => trim($_POST['descripcion'] ?? '')
            ];
            $this->categoriaModel->guardar($data);
        }

        header('Location: ' . BASE_URL . '/admin/categorias');
        exit;
    }
}