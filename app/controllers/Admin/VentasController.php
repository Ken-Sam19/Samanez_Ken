<?php

namespace App\Controllers\Admin;

use App\Models\Admin\Ventas;
use Core\Controller;

class VentasController extends Controller
{
    protected $ventaModel;

    public function __construct()
    {
        parent::__construct();
        $this->ventaModel = new Ventas();
    }

    public function index()
    {
        $this->view('admin/ventas/index', [
            'isAdmin' => true,
            'module' => 'admin',
            'pageTitle' => 'Productos vendidos',
            'productosVendidos' => $this->ventaModel->listarProductosVendidos()
        ]);
        exit;
    }
}
