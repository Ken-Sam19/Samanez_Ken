<?php

namespace App\Controllers\Tienda;

use Core\Controller;

class OfertasController extends Controller
{
    public function index()
    {
        $productos = require __DIR__ . '/../../data/tiendaProductos.php';
        $ofertas = [];
        $ofertaDestacada = null;
        $descuentoMaximo = 0;

        foreach ($productos as $producto) {
            $descuento = (int)($producto['descuento'] ?? 0);
            if ($descuento <= 0) {
                continue;
            }

            $producto['descuento'] = $descuento;
            $producto['precio_oferta'] = round($producto['precio'] * (1 - $descuento / 100), 2);
            $producto['ahorro'] = round($producto['precio'] - $producto['precio_oferta'], 2);
            $ofertas[] = $producto;

            if ($descuento > $descuentoMaximo) {
                $descuentoMaximo = $descuento;
                $ofertaDestacada = $producto;
            }
        }

        $this->view('tienda/ofertas/index', [
            'ofertas' => $ofertas,
            'ofertaDestacada' => $ofertaDestacada,
            'descuentoMaximo' => $descuentoMaximo,
            'isTienda' => true,
            'module' => 'tienda',
            'pageTitle' => 'Ofertas de tecnología'
        ]);
        exit;
    }
}
