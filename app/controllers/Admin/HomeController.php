<?php

namespace App\Controllers\Admin;

use Core\Controller;
use Core\Model;
use PDO;

class HomeController extends Controller
{
    public function __construct()
    {
        parent::__construct();

    }

    public function index()
    {
        $model = new Model();
        $db = $model->getDB();

        $monthStart = new \DateTimeImmutable('first day of this month');
        $periodStart = $monthStart->modify('-5 months');
        $periodEnd = $monthStart->modify('+1 month');

        $monthlySalesQuery = $db->prepare(
            "SELECT DATE_FORMAT(fecha_venta, '%Y-%m') AS period,
                    COUNT(*) AS order_count,
                    COALESCE(SUM(total_venta), 0) AS revenue
             FROM ventas
             WHERE fecha_venta >= :period_start
               AND fecha_venta < :period_end
               AND estado IN ('Pagado', 'Enviado', 'Entregado')
             GROUP BY DATE_FORMAT(fecha_venta, '%Y-%m')"
        );
        $monthlySalesQuery->execute([
            ':period_start' => $periodStart->format('Y-m-d H:i:s'),
            ':period_end' => $periodEnd->format('Y-m-d H:i:s')
        ]);
        $monthlySales = $monthlySalesQuery->fetchAll(PDO::FETCH_ASSOC);

        $spanishMonths = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
        $spanishMonthNames = [
            'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio',
            'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'
        ];
        $monthlySummary = [];
        for ($month = $periodStart; $month < $periodEnd; $month = $month->modify('+1 month')) {
            $key = $month->format('Y-m');
            $monthlySummary[$key] = [
                'label' => $spanishMonths[(int)$month->format('n') - 1],
                'orders' => 0,
                'revenue' => 0.0
            ];
        }
        foreach ($monthlySales as $month) {
            if (isset($monthlySummary[$month['period']])) {
                $monthlySummary[$month['period']]['orders'] = (int)$month['order_count'];
                $monthlySummary[$month['period']]['revenue'] = (float)$month['revenue'];
            }
        }

        $currentMonthKey = $monthStart->format('Y-m');
        $currentMonth = $monthlySummary[$currentMonthKey];
        $pendingOrders = (int)$db->query("SELECT COUNT(*) FROM ventas WHERE estado = 'Pendiente'")->fetchColumn();
        $lowStockCount = (int)$db->query(
            'SELECT COUNT(*) FROM productos WHERE activo = 1 AND stock_actual <= 5'
        )->fetchColumn();

        $statusQuery = $db->prepare(
            'SELECT estado, COUNT(*) AS order_count
             FROM ventas
             WHERE fecha_venta >= :period_start AND fecha_venta < :period_end
             GROUP BY estado'
        );
        $statusQuery->execute([
            ':period_start' => $monthStart->format('Y-m-d H:i:s'),
            ':period_end' => $periodEnd->format('Y-m-d H:i:s')
        ]);
        $statusCounts = $statusQuery->fetchAll(PDO::FETCH_KEY_PAIR);

        $recentSales = $db->query(
            "SELECT v.id, v.fecha_venta, v.estado, v.total_venta,
                    CONCAT_WS(' ', u.nombre, u.apellidos) AS customer_name,
                    COALESCE(items.item_count, 0) AS item_count
             FROM ventas v
             LEFT JOIN usuarios u ON u.id = v.usuario_id
             LEFT JOIN (
                 SELECT venta_id, SUM(cantidad) AS item_count
                 FROM detalle_ventas
                 GROUP BY venta_id
             ) items ON items.venta_id = v.id
             ORDER BY v.fecha_venta DESC, v.id DESC
             LIMIT 6"
        )->fetchAll(PDO::FETCH_ASSOC);

        $lowStockProducts = $db->query(
            'SELECT p.nombre, p.stock_actual, c.nombre AS category_name
             FROM productos p
             LEFT JOIN categorias c ON c.id = p.categoria_id
             WHERE p.activo = 1 AND p.stock_actual <= 5
             ORDER BY p.stock_actual ASC, p.nombre ASC
             LIMIT 5'
        )->fetchAll(PDO::FETCH_ASSOC);

        $this->view('admin/index', [
            'isAdmin' => true,
            'pageTitle' => 'Sistema de Administración',
            'module' => 'admin',
            'currentMonth' => ucfirst($spanishMonthNames[(int)$monthStart->format('n') - 1]) . ' ' . $monthStart->format('Y'),
            'currentMonthOrders' => $currentMonth['orders'],
            'currentMonthRevenue' => $currentMonth['revenue'],
            'pendingOrders' => $pendingOrders,
            'lowStockCount' => $lowStockCount,
            'activeCustomers' => (int)$db->query(
                'SELECT COUNT(*) FROM usuarios WHERE rol_id = 2 AND activo = 1'
            )->fetchColumn(),
            'monthlyLabels' => array_column($monthlySummary, 'label'),
            'monthlyRevenue' => array_column($monthlySummary, 'revenue'),
            'monthlyOrderCounts' => array_column($monthlySummary, 'orders'),
            'statusLabels' => array_keys($statusCounts),
            'statusValues' => array_map('intval', array_values($statusCounts)),
            'recentSales' => $recentSales,
            'lowStockProducts' => $lowStockProducts
        ]);
    }
}
