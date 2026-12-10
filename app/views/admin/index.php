<?php
$escape = static function ($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
};
$currency = static function ($value) {
    return 'S/ ' . number_format((float)$value, 2, '.', ',');
};
$statusClasses = [
    'Pagado' => 'paid',
    'Enviado' => 'shipped',
    'Entregado' => 'delivered',
    'Pendiente' => 'pending',
    'Cancelado' => 'cancelled'
];
$chartJsonFlags = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT;
$today = new DateTimeImmutable('today');
$todayLabel = $today->format('d/m/Y');
require __DIR__ . '/../layouts/header.php';
?>

<main class="admin-dashboard">
  <section class="dashboard-hero">
    <div>
      <span class="dashboard-eyebrow">SIGI · ADMINISTRACIÓN</span>
      <h1>Panel de control</h1>
      <p>Un resumen claro de la actividad y el estado de tu tienda.</p>
    </div>
    <div class="dashboard-hero-actions">
      <span class="dashboard-date"><i class="mdi mdi-calendar-month-outline"></i> <?= $escape($todayLabel) ?></span>
      <a class="dashboard-primary-action" href="<?= BASE_URL ?>/admin/ventas">
        <i class="mdi mdi-receipt-text-outline"></i> Ver ventas
      </a>
    </div>
  </section>

  <section class="dashboard-stats" aria-label="Indicadores principales">
    <a class="dashboard-stat" href="<?= BASE_URL ?>/admin/ventas">
      <span class="stat-icon stat-icon-blue"><i class="mdi mdi-chart-box-outline"></i></span>
      <span class="stat-label">Ventas del mes</span>
      <strong><?= number_format((int)$currentMonthOrders) ?></strong>
      <span class="stat-footnote"><?= $escape($currentMonth) ?></span>
    </a>
    <article class="dashboard-stat">
      <span class="stat-icon stat-icon-green"><i class="mdi mdi-cash-multiple"></i></span>
      <span class="stat-label">Ingresos del mes</span>
      <strong><?= $currency($currentMonthRevenue) ?></strong>
      <span class="stat-footnote">Ventas pagadas y completadas</span>
    </article>
    <a class="dashboard-stat" href="<?= BASE_URL ?>/admin/usuarios">
      <span class="stat-icon stat-icon-violet"><i class="mdi mdi-account-group-outline"></i></span>
      <span class="stat-label">Clientes activos</span>
      <strong><?= number_format((int)$activeCustomers) ?></strong>
      <span class="stat-footnote">Cuentas habilitadas</span>
    </a>
    <a class="dashboard-stat" href="<?= BASE_URL ?>/admin/productos">
      <span class="stat-icon <?= $lowStockCount > 0 ? 'stat-icon-amber' : 'stat-icon-green' ?>">
        <i class="mdi mdi-package-variant-closed-alert"></i>
      </span>
      <span class="stat-label">Productos con stock bajo</span>
      <strong><?= number_format((int)$lowStockCount) ?></strong>
      <span class="stat-footnote">Stock igual o menor a 5</span>
    </a>
  </section>

  <section class="dashboard-panels">
    <article class="dashboard-panel sales-panel">
      <div class="panel-heading">
        <div>
          <span class="panel-kicker">RENDIMIENTO</span>
          <h2>Ventas de los últimos 6 meses</h2>
        </div>
        <span class="panel-icon"><i class="mdi mdi-chart-bar"></i></span>
      </div>
      <div class="sales-chart-wrap">
        <canvas id="monthlySalesChart" role="img" aria-label="Ingresos y cantidad de ventas de los últimos seis meses"></canvas>
      </div>
      <div class="chart-legend-note">
        <span><i class="legend-dot legend-revenue"></i> Ingresos</span>
        <span><i class="legend-dot legend-orders"></i> Número de ventas</span>
      </div>
    </article>

    <article class="dashboard-panel status-panel">
      <div class="panel-heading">
        <div>
          <span class="panel-kicker">SEGUIMIENTO</span>
          <h2>Estado de pedidos</h2>
          <p>Resumen del mes actual</p>
        </div>
        <span class="panel-icon"><i class="mdi mdi-progress-check"></i></span>
      </div>
      <?php if (array_sum($statusValues) > 0): ?>
        <div class="status-chart-wrap">
          <canvas id="orderStatusChart" role="img" aria-label="Distribución de pedidos por estado en el mes actual"></canvas>
        </div>
      <?php else: ?>
        <div class="dashboard-empty">
          <i class="mdi mdi-chart-donut"></i>
          <span>Aún no hay pedidos este mes.</span>
        </div>
      <?php endif; ?>
      <div class="pending-summary">
        <span class="pending-summary-icon"><i class="mdi mdi-clock-outline"></i></span>
        <span><strong><?= number_format((int)$pendingOrders) ?></strong> pedidos pendientes en total</span>
        <?php if ($pendingOrders > 0): ?>
          <a href="<?= BASE_URL ?>/admin/ventas" aria-label="Revisar ventas pendientes"><i class="mdi mdi-arrow-right"></i></a>
        <?php endif; ?>
      </div>
    </article>
  </section>

  <section class="dashboard-lists">
    <article class="dashboard-panel list-panel">
      <div class="panel-heading">
        <div>
          <span class="panel-kicker">ACTIVIDAD RECIENTE</span>
          <h2>Últimas ventas</h2>
        </div>
        <a class="panel-link" href="<?= BASE_URL ?>/admin/ventas">Ver todas <i class="mdi mdi-arrow-right"></i></a>
      </div>
      <?php if ($recentSales): ?>
        <div class="table-responsive dashboard-table-wrap">
          <table class="table dashboard-table">
            <thead>
              <tr>
                <th>Venta</th>
                <th>Cliente</th>
                <th>Unidades</th>
                <th>Estado</th>
                <th class="text-right">Total</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($recentSales as $sale): ?>
                <?php $statusClass = $statusClasses[$sale['estado']] ?? 'neutral'; ?>
                <?php $saleDate = new DateTimeImmutable($sale['fecha_venta']); ?>
                <tr>
                  <td>
                    <strong class="sale-number">#<?= $escape($sale['id']) ?></strong>
                    <span class="table-secondary"><?= $escape($saleDate->format('d/m/Y · H:i')) ?></span>
                  </td>
                  <td><?= $escape(trim($sale['customer_name']) !== '' ? $sale['customer_name'] : 'Cliente') ?></td>
                  <td><?= number_format((int)$sale['item_count']) ?></td>
                  <td><span class="status-badge status-<?= $escape($statusClass) ?>"><?= $escape($sale['estado']) ?></span></td>
                  <td class="text-right sale-total"><?= $currency($sale['total_venta']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="dashboard-empty list-empty">
          <i class="mdi mdi-receipt-text-outline"></i>
          <span>Las ventas aparecerán aquí cuando se registren.</span>
        </div>
      <?php endif; ?>
    </article>

    <article class="dashboard-panel inventory-panel">
      <div class="panel-heading">
        <div>
          <span class="panel-kicker">INVENTARIO</span>
          <h2>Stock por revisar</h2>
        </div>
        <a class="panel-link" href="<?= BASE_URL ?>/admin/productos">Productos <i class="mdi mdi-arrow-right"></i></a>
      </div>
      <?php if ($lowStockProducts): ?>
        <ul class="stock-list">
          <?php foreach ($lowStockProducts as $product): ?>
            <li>
              <span class="stock-product-icon"><i class="mdi mdi-package-variant"></i></span>
              <span class="stock-product-info">
                <strong><?= $escape($product['nombre']) ?></strong>
                <small><?= $escape($product['category_name'] ?: 'Sin categoría') ?></small>
              </span>
              <span class="stock-count <?= (int)$product['stock_actual'] === 0 ? 'stock-empty' : '' ?>">
                <?= number_format((int)$product['stock_actual']) ?>
                <small><?= (int)$product['stock_actual'] === 1 ? 'unidad' : 'unidades' ?></small>
              </span>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <div class="dashboard-empty list-empty">
          <i class="mdi mdi-check-circle-outline"></i>
          <span>Todo el inventario está por encima del mínimo.</span>
        </div>
      <?php endif; ?>
    </article>
  </section>
</main>

<style>
  .admin-dashboard {
    --dashboard-ink: #17243b;
    --dashboard-muted: #8290a5;
    --dashboard-border: #edf0f5;
    padding-bottom: 32px;
    color: var(--dashboard-ink);
  }

  .dashboard-hero {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    margin-bottom: 25px;
    padding: 28px 32px;
    overflow: hidden;
    border-radius: 16px;
    color: #fff;
    background: linear-gradient(115deg, #172b4d 0%, #274c77 58%, #3676a7 100%);
    box-shadow: 0 12px 30px rgba(30, 65, 103, .14);
  }

  .dashboard-eyebrow,
  .panel-kicker {
    display: block;
    margin-bottom: 8px;
    color: #a9c5e0;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.5px;
  }

  .dashboard-hero h1 {
    margin: 0;
    color: #fff;
    font-size: 27px;
    font-weight: 700;
    letter-spacing: -.5px;
  }

  .dashboard-hero p {
    margin: 7px 0 0;
    color: rgba(255, 255, 255, .76);
    font-size: 13px;
  }

  .dashboard-hero-actions {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-shrink: 0;
  }

  .dashboard-date {
    color: rgba(255, 255, 255, .82);
    font-size: 12px;
  }

  .dashboard-date i {
    margin-right: 5px;
  }

  .dashboard-primary-action {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 10px 15px;
    border-radius: 8px;
    color: #18395d;
    background: #fff;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    transition: transform .18s ease, box-shadow .18s ease;
  }

  .dashboard-primary-action:hover {
    color: #18395d;
    text-decoration: none;
    transform: translateY(-1px);
    box-shadow: 0 5px 14px rgba(0, 0, 0, .14);
  }

  .dashboard-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 20px;
  }

  .dashboard-stat {
    position: relative;
    display: flex;
    min-height: 148px;
    flex-direction: column;
    align-items: flex-start;
    padding: 19px 20px 16px;
    border: 1px solid var(--dashboard-border);
    border-radius: 13px;
    background: #fff;
    box-shadow: 0 4px 14px rgba(24, 44, 75, .035);
    text-decoration: none;
    transition: transform .18s ease, box-shadow .18s ease;
  }

  a.dashboard-stat:hover {
    text-decoration: none;
    transform: translateY(-2px);
    box-shadow: 0 10px 22px rgba(24, 44, 75, .09);
  }

  .stat-icon,
  .panel-icon,
  .stock-product-icon,
  .pending-summary-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 10px;
  }

  .stat-icon {
    width: 36px;
    height: 36px;
    margin-bottom: 12px;
    font-size: 19px;
  }

  .stat-icon-blue { color: #3974bd; background: #edf4ff; }
  .stat-icon-green { color: #2d9c78; background: #eaf8f2; }
  .stat-icon-violet { color: #7b65bb; background: #f2effc; }
  .stat-icon-amber { color: #c5892b; background: #fff5e4; }

  .stat-label {
    color: #7f8ba0;
    font-size: 11px;
    font-weight: 600;
  }

  .dashboard-stat strong {
    margin-top: 3px;
    color: var(--dashboard-ink);
    font-size: 22px;
    font-weight: 700;
    letter-spacing: -.35px;
    line-height: 1.35;
  }

  .stat-footnote {
    margin-top: 3px;
    color: #9aa5b5;
    font-size: 10px;
  }

  .dashboard-panels {
    display: grid;
    grid-template-columns: minmax(0, 1.7fr) minmax(260px, .9fr);
    gap: 16px;
    margin-bottom: 20px;
  }

  .dashboard-lists {
    display: grid;
    grid-template-columns: minmax(0, 1.55fr) minmax(280px, .9fr);
    gap: 16px;
  }

  .dashboard-panel {
    min-width: 0;
    padding: 21px 22px;
    border: 1px solid var(--dashboard-border);
    border-radius: 13px;
    background: #fff;
    box-shadow: 0 4px 14px rgba(24, 44, 75, .035);
  }

  .panel-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 15px;
  }

  .panel-kicker {
    margin-bottom: 5px;
    color: #98a5b7;
    font-size: 9px;
    letter-spacing: 1.2px;
  }

  .panel-heading h2 {
    margin: 0;
    color: var(--dashboard-ink);
    font-size: 15px;
    font-weight: 700;
  }

  .panel-heading p {
    margin: 5px 0 0;
    color: var(--dashboard-muted);
    font-size: 11px;
  }

  .panel-icon {
    width: 34px;
    height: 34px;
    color: #5b7fa8;
    background: #f1f5fa;
    font-size: 18px;
  }

  .sales-chart-wrap {
    position: relative;
    height: 235px;
  }

  .status-chart-wrap {
    position: relative;
    width: 100%;
    height: 175px;
    margin: 3px auto 10px;
  }

  .chart-legend-note {
    display: flex;
    gap: 18px;
    margin-top: 12px;
    color: #8793a6;
    font-size: 10px;
  }

  .chart-legend-note span {
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }

  .legend-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
  }

  .legend-revenue { background: #4c83c3; }
  .legend-orders { background: #2caf91; }

  .pending-summary {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-top: 12px;
    padding: 11px 12px;
    border-radius: 9px;
    color: #68778c;
    background: #f7f9fc;
    font-size: 11px;
  }

  .pending-summary-icon {
    width: 28px;
    height: 28px;
    color: #c5892b;
    background: #fff1d7;
    font-size: 16px;
  }

  .pending-summary strong {
    color: var(--dashboard-ink);
  }

  .pending-summary a {
    margin-left: auto;
    color: #537ba8;
    font-size: 17px;
  }

  .panel-link {
    flex-shrink: 0;
    color: #4777a8;
    font-size: 10px;
    font-weight: 600;
  }

  .panel-link:hover {
    color: #234f7b;
    text-decoration: none;
  }

  .dashboard-table {
    margin-bottom: 0;
    color: #536176;
    font-size: 11px;
  }

  .dashboard-table thead th {
    padding: 9px 10px;
    border-top: 0;
    border-bottom: 1px solid var(--dashboard-border);
    color: #99a4b4;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: .45px;
    text-transform: uppercase;
    white-space: nowrap;
  }

  .dashboard-table tbody td {
    padding: 11px 10px;
    border-top: 1px solid #f2f4f7;
    vertical-align: middle;
    white-space: nowrap;
  }

  .dashboard-table tbody tr:first-child td {
    border-top: 0;
  }

  .dashboard-table tbody tr:hover {
    background: #fafbfd;
  }

  .sale-number,
  .sale-total {
    color: var(--dashboard-ink);
    font-weight: 700;
  }

  .table-secondary {
    display: block;
    margin-top: 3px;
    color: #a0a9b7;
    font-size: 9px;
  }

  .status-badge {
    display: inline-block;
    padding: 4px 8px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 600;
  }

  .status-paid,
  .status-delivered { color: #28866a; background: #eaf7f1; }
  .status-shipped { color: #3e78b4; background: #edf4fc; }
  .status-pending { color: #a87722; background: #fff5e5; }
  .status-cancelled { color: #b94d59; background: #fceef0; }
  .status-neutral { color: #64748b; background: #f0f3f7; }

  .stock-list {
    margin: 0;
    padding: 0;
    list-style: none;
  }

  .stock-list li {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 11px 0;
    border-bottom: 1px solid #f0f2f6;
  }

  .stock-list li:last-child {
    border-bottom: 0;
  }

  .stock-product-icon {
    width: 34px;
    height: 34px;
    color: #788ba2;
    background: #f2f5f8;
    font-size: 17px;
  }

  .stock-product-info {
    display: flex;
    min-width: 0;
    flex: 1;
    flex-direction: column;
  }

  .stock-product-info strong {
    overflow: hidden;
    color: #34445a;
    font-size: 11px;
    font-weight: 600;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  .stock-product-info small {
    margin-top: 3px;
    color: #a0a9b7;
    font-size: 9px;
  }

  .stock-count {
    min-width: 52px;
    color: #a87722;
    font-size: 14px;
    font-weight: 700;
    text-align: right;
  }

  .stock-count small {
    display: block;
    color: #9ba6b5;
    font-size: 8px;
    font-weight: 500;
  }

  .stock-count.stock-empty {
    color: #c94f5a;
  }

  .dashboard-empty {
    display: flex;
    min-height: 148px;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    color: #99a5b5;
    font-size: 11px;
    text-align: center;
  }

  .dashboard-empty i {
    color: #b8c5d4;
    font-size: 27px;
  }

  .list-empty {
    min-height: 180px;
  }

  @media (max-width: 1100px) {
    .dashboard-stats {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .dashboard-panels,
    .dashboard-lists {
      grid-template-columns: minmax(0, 1fr);
    }
  }

  @media (max-width: 575px) {
    .dashboard-hero {
      align-items: flex-start;
      flex-direction: column;
      padding: 23px 20px;
    }

    .dashboard-hero h1 {
      font-size: 23px;
    }

    .dashboard-hero-actions {
      width: 100%;
      justify-content: space-between;
    }

    .dashboard-stats {
      gap: 10px;
    }

    .dashboard-stat {
      min-height: 140px;
      padding: 15px;
    }

    .dashboard-stat strong {
      font-size: 18px;
    }

    .dashboard-panel {
      padding: 18px 15px;
    }

    .sales-chart-wrap {
      height: 210px;
    }
  }
</style>

<script src="<?= BASE_URL ?>/assets/libs/chart-js/chart.min.js"></script>
<script>
  (function () {
    if (typeof Chart === 'undefined') return;

    var labels = <?= json_encode($monthlyLabels, $chartJsonFlags) ?>;
    var revenue = <?= json_encode($monthlyRevenue, $chartJsonFlags) ?>;
    var orders = <?= json_encode($monthlyOrderCounts, $chartJsonFlags) ?>;
    var statusLabels = <?= json_encode($statusLabels, $chartJsonFlags) ?>;
    var statusValues = <?= json_encode($statusValues, $chartJsonFlags) ?>;
    var statusColors = {
      Pagado: '#4c83c3',
      Enviado: '#57a4c6',
      Entregado: '#2caf91',
      Pendiente: '#e8b057',
      Cancelado: '#d7747d'
    };

    var monthlyCanvas = document.getElementById('monthlySalesChart');
    if (monthlyCanvas) {
      new Chart(monthlyCanvas.getContext('2d'), {
        type: 'bar',
        data: {
          labels: labels,
          datasets: [
            {
              type: 'bar',
              label: 'Ingresos (S/)',
              data: revenue,
              yAxisID: 'revenue',
              backgroundColor: 'rgba(76, 131, 195, .18)',
              borderColor: '#4c83c3',
              borderWidth: 1,
              maxBarThickness: 30
            },
            {
              type: 'line',
              label: 'Ventas',
              data: orders,
              yAxisID: 'orders',
              borderColor: '#2caf91',
              backgroundColor: '#2caf91',
              borderWidth: 2,
              pointRadius: 3,
              pointHoverRadius: 5,
              fill: false,
              lineTension: .3
            }
          ]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          legend: { display: false },
          tooltips: {
            mode: 'index',
            intersect: false,
            callbacks: {
              label: function (tooltipItem, chartData) {
                var name = chartData.datasets[tooltipItem.datasetIndex].label;
                var value = Number(tooltipItem.yLabel || 0);
                return name.indexOf('Ingresos') === 0
                  ? name + ': S/ ' + value.toLocaleString('es-PE', { minimumFractionDigits: 2, maximumFractionDigits: 2 })
                  : name + ': ' + value;
              }
            }
          },
          scales: {
            xAxes: [{
              gridLines: { display: false, drawBorder: false },
              ticks: { fontColor: '#8996a8', fontSize: 10 }
            }],
            yAxes: [
              {
                id: 'revenue',
                position: 'left',
                gridLines: { color: '#edf1f6', drawBorder: false, borderDash: [3, 3] },
                ticks: {
                  beginAtZero: true,
                  fontColor: '#8996a8',
                  fontSize: 9,
                  callback: function (value) { return 'S/ ' + Number(value).toLocaleString('es-PE'); }
                }
              },
              {
                id: 'orders',
                position: 'right',
                gridLines: { drawOnChartArea: false, drawBorder: false },
                ticks: { beginAtZero: true, precision: 0, fontColor: '#8996a8', fontSize: 9 }
              }
            ]
          }
        }
      });
    }

    var statusCanvas = document.getElementById('orderStatusChart');
    if (statusCanvas) {
      new Chart(statusCanvas.getContext('2d'), {
        type: 'doughnut',
        data: {
          labels: statusLabels,
          datasets: [{
            data: statusValues,
            backgroundColor: statusLabels.map(function (label) { return statusColors[label] || '#9aa7b8'; }),
            borderWidth: 0,
            hoverBorderWidth: 2,
            hoverBorderColor: '#ffffff'
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          cutoutPercentage: 72,
          legend: {
            position: 'bottom',
            labels: { boxWidth: 8, padding: 14, fontColor: '#7f8ba0', fontSize: 10 }
          },
          tooltips: {
            callbacks: {
              label: function (tooltipItem, chartData) {
                return ' ' + chartData.labels[tooltipItem.index] + ': ' + chartData.datasets[0].data[tooltipItem.index];
              }
            }
          }
        }
      });
    }
  })();
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
