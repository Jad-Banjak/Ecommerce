<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Check if user is logged in
if(!isset($_SESSION['login']) || $_SESSION['login'] !== true){
    header('Location: login.php');
    exit;
}

require_once('class/orders.class.php');
require_once('class/products.class.php');
$orders = new orders();
$products = new products();

$stats = array(
    'total_orders' => 0,
    'total_products' => 0,
    'revenue_today' => 0,
    'revenue_week' => 0,
    'revenue_month' => 0,
    'revenue_all' => 0
);
$sales_chart = array('labels' => array(), 'values' => array());
$recent_orders = array();
$low_stock_products = array();

try {
    $stats = $orders->getdashboardstats();
    $sales_chart = $orders->getsaleschartdata(7);
    $recent_orders = $orders->getrecentorders(6);
    $low_stock_products = $products->getlowstockproducts(5, 10);
} catch (Exception $e) {
    // Keep defaults and allow dashboard to load.
}
?>
<?php include('common/head.php') ?>
    <style>
        .metric-card {
            border-left: 4px solid #0d6efd;
        }
        .metric-card .value {
            font-size: 1.4rem;
            font-weight: 700;
        }
        .recent-orders-table th,
        .recent-orders-table td {
            vertical-align: middle;
        }
        .low-stock-table th,
        .low-stock-table td {
            vertical-align: middle;
        }
    </style>
    <body class="sb-nav-fixed">
     <?php include('common/navbar.php') ?>  
        <div id="layoutSidenav">
          <?php include('common/sidebar.php') ?>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Dashboard</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>

                        <div class="row g-3 mb-4">
                            <div class="col-xl-3 col-md-6">
                                <div class="card metric-card shadow-sm h-100">
                                    <div class="card-body">
                                        <div class="text-muted">Total Orders</div>
                                        <div class="value"><?php echo number_format($stats['total_orders']) ?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card metric-card shadow-sm h-100">
                                    <div class="card-body">
                                        <div class="text-muted">Total Products</div>
                                        <div class="value"><?php echo number_format($stats['total_products']) ?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-2 col-md-4">
                                <div class="card metric-card shadow-sm h-100">
                                    <div class="card-body">
                                        <div class="text-muted">Revenue Today</div>
                                        <div class="value">$<?php echo number_format($stats['revenue_today'], 2) ?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-2 col-md-4">
                                <div class="card metric-card shadow-sm h-100">
                                    <div class="card-body">
                                        <div class="text-muted">Revenue This Week</div>
                                        <div class="value">$<?php echo number_format($stats['revenue_week'], 2) ?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-2 col-md-4">
                                <div class="card metric-card shadow-sm h-100">
                                    <div class="card-body">
                                        <div class="text-muted">All Revenue</div>
                                        <div class="value">$<?php echo number_format($stats['revenue_all'], 2) ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card mb-4 shadow-sm">
                            <div class="card-header">
                                <i class="fas fa-chart-line me-1"></i>
                                Sales Chart (Last 7 Days)
                            </div>
                            <div class="card-body">
                                <canvas id="salesChart" height="90"></canvas>
                            </div>
                        </div>

                        <div class="card mb-4 shadow-sm">
                            <div class="card-header">
                                <i class="fas fa-receipt me-1"></i>
                                Recent Orders
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered recent-orders-table mb-0">
                                        <thead>
                                            <tr>
                                                <th>Order #</th>
                                                <th>Client</th>
                                                <th>Date</th>
                                                <th>Status</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($recent_orders)) { ?>
                                                <?php foreach ($recent_orders as $order) { 
                                                    $current_status = isset($order['Status']) ? $order['Status'] : (isset($order['status']) ? $order['status'] : 'N/A');
                                                ?>
                                                <tr>
                                                    <td>#<?php echo htmlspecialchars($order['OrderID']) ?></td>
                                                    <td><?php echo htmlspecialchars($order['client_name']) ?></td>
                                                    <td><?php echo htmlspecialchars($order['OrderDate']) ?></td>
                                                    <td><?php echo htmlspecialchars($current_status) ?></td>
                                                    <td>$<?php echo number_format((float)$order['TotalAmount'], 2) ?></td>
                                                </tr>
                                                <?php } ?>
                                            <?php } else { ?>
                                                <tr>
                                                    <td colspan="5" class="text-center">No recent orders found.</td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="card mb-4 shadow-sm">
                            <div class="card-header">
                                <i class="fas fa-triangle-exclamation me-1 text-warning"></i>
                                Low Stock Alerts (<= 5)
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered low-stock-table mb-0">
                                        <thead>
                                            <tr>
                                                <th>Product</th>
                                                <th>Category</th>
                                                <th>Stock Quantity</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($low_stock_products)) { ?>
                                                <?php foreach ($low_stock_products as $product) { ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($product['Name']) ?></td>
                                                    <td><?php echo htmlspecialchars(isset($product['CategoryName']) ? $product['CategoryName'] : 'N/A') ?></td>
                                                    <td>
                                                        <span class="badge bg-warning text-dark">
                                                            <?php echo htmlspecialchars($product['StockQuantity']) ?>
                                                        </span>
                                                    </td>
                                                </tr>
                                                <?php } ?>
                                            <?php } else { ?>
                                                <tr>
                                                    <td colspan="3" class="text-center">No low stock alerts.</td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
               <?php include('common/footer.php') ?>
            </div>
        </div>
<?php include('common/script.php') ?>
    <script>
        $(document).ready(function() {
            var chartLabels = <?php echo json_encode($sales_chart['labels']); ?>;
            var chartValues = <?php echo json_encode($sales_chart['values']); ?>;

            var ctx = document.getElementById('salesChart');
            if (ctx) {
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: chartLabels,
                        datasets: [{
                            label: 'Sales ($)',
                            data: chartValues,
                            borderColor: 'rgba(13,110,253,1)',
                            backgroundColor: 'rgba(13,110,253,0.15)',
                            borderWidth: 2,
                            pointRadius: 3,
                            pointBackgroundColor: 'rgba(13,110,253,1)',
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        scales: {
                            yAxes: [{
                                ticks: {
                                    beginAtZero: true
                                }
                            }]
                        }
                    }
                });
            }
        });
    </script>
    </body>
</html>

