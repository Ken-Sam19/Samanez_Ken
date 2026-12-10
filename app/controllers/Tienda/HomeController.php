<?php

namespace App\Controllers\Tienda;

use Core\Controller;

class HomeController extends Controller
{
    public function __construct()
    {
        parent::__construct();

    }

    public function index()
    {
        $productosCatalogo = require __DIR__ . '/../../data/tiendaProductos.php';

        $this->view('tienda/index', [
            'productosCatalogo' => $productosCatalogo,
            'isTienda'  => true,
            'pageTitle' => 'Sistema de Tienda',
            'module'    => 'tienda'
        ]);
    }
}
