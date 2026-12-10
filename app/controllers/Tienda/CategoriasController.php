<?php

namespace App\Controllers\Tienda;

use App\Models\Admin\Categorias;
use Core\Controller;

require_once __DIR__ . '/../../models/Admin/Categorias.php';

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
        $categorias = $this->categoriaModel->categorias_select();

        $this->view('tienda/categorias/index', [
            'categorias' => $categorias,
            'isTienda' => true,
            'module' => 'tienda',
            'pageTitle' => 'Categorías de la tienda'
        ]);
        exit;
    }
}
