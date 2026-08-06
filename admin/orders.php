<?php
session_start();
require_once '../includes/database.php';

// =====================================================================
// 1. ADMIN SECURITY & LOGIN CHECK
// =====================================================================
$admin_password = "admin1234"; // 🔒 Change your password here

// Handle Logout
if (isset($_GET['logout'])) {
    unset($_SESSION['admin_logged_in']);
    header("Location: orders.php");
    exit();
}

// Handle Login Form Submission
if (isset($_POST['login_pass'])) {
    if ($_POST['login_pass'] === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
    } else {
        $login_error = "Incorrect password!";
    }
}

// Render Login Screen if not authenticated
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true): 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | CrunchPop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark d-flex align-items-center justify-content-center vh-100">
    <div class="card shadow p-4 rounded-3" style="width: 100%; max-width: 400px;">
        <h3 class="fw-bold text-center mb-3">🔒 Admin Access</h3>
        
        <?php if (isset($login_error)): ?>
            <div class="alert alert-danger p-2 text-center small"><?= $login_error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-bold">Enter Password</label>
                <input type="password" name="login_pass" class="form-control form-control-lg" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-warning w-100 btn-lg fw-bold">Login</button>
        </form>
    </div>
</body>
</html>
<?php 
exit(); // Stop script execution for unauthorized users
endif; 

// =====================================================================
// 2. HANDLE STATUS UPDATE ACTION
// =====================================================================
$filter = $_GET['filter'] ?? 'active';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id   = (int)$_POST['order_id'];
    $new_status = $_POST['status'];

    $update_sql = "UPDATE orders SET status = ? WHERE order_id = ?";
    $stmt = mysqli_prepare($conn, $update_sql);
    mysqli_stmt_bind_param($stmt, "si", $new_status, $order_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: orders.php?filter=" . urlencode($filter));
    exit();
}

// =====================================================================
// 3. FETCH FILTERED ORDERS & DAILY REVENUE
// =====================================================================
$where_clause = "";
if ($filter === 'active') {
    $where_clause = "WHERE o.status != 'Completed'";
} elseif ($filter === 'completed') {
    $where_clause = "WHERE o.status = 'Completed'";
}

$sql = "SELECT 
            o.order_id, 
            o.customer_name, 
            o.phone, 
            o.notes, 
            o.total, 
            o.status,
            o.created_at,
            co.product_name, 
            co.sauce, 
            co.quantity, 
            co.price AS item_price
        FROM orders o
        LEFT JOIN crunchpop_orders co ON o.order_id = co.order_id
        $where_clause
        ORDER BY o.order_id DESC";

$result = mysqli_query($conn, $sql);

$orders = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $id = $row['order_id'];
        
        if (!isset($orders[$id])) {
            $orders[$id] = [
                'order_id'      => $row['order_id'],
                'customer_name' => $row['customer_name'],
                'phone'         => $row['phone'],
                'notes'         => $row['notes'],
                'total'         => $row['total'],
                'status'        => $row['status'] ?? 'Pending',
                'created_at'    => $row['created_at'],
                'items'         => []
            ];
        }

        if (!empty($row['product_name'])) {
            $orders[$id]['items'][] = [
                'product_name' => $row['product_name'],
                'sauce'        => $row['sauce'],
                'quantity'     => $row['quantity'],
                'price'        => $row['item_price']
            ];
        }
    }
}

// Calculate Today's Total Revenue
$today_sql = "SELECT SUM(total) AS today_total FROM orders WHERE DATE(created_at) = CURDATE()";
$today_res = mysqli_query($conn, $today_sql);
$today_data = mysqli_fetch_assoc($today_res);
$today_revenue = $today_data['today_total'] ?? 0;

$page_title = "Admin - Orders Dashboard";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#212529">
    <title><?= $page_title; ?> | CrunchPop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">🍗 CrunchPop Admin</a>
        <div>
            <a href="../menu.php" class="btn btn-outline-light btn-sm me-2">Customer View ➡️</a>
            <a href="orders.php?logout=true" class="btn btn-outline-danger btn-sm">Logout 🚪</a>
        </div>
    </div>
</nav>

<div class="container my-4 my-md-5">
    
    <!-- Top Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
        <div>
            <h1 class="fw-bold mb-1">📦 Incoming Orders</h1>
            <p class="text-muted mb-0">Manage customer orders in real-time</p>
        </div>
        <div>
            <button onclick="window.location.reload();" class="btn btn-outline-secondary w-100 w-md-auto">
                🔄 Refresh Orders
            </button>
        </div>
    </div>

    <!-- Filters & Today's Revenue Summary -->
    <div class="row align-items-center mb-4 g-3">
        <div class="col-12 col-md-8">
            <div class="btn-group w-100 w-md-auto" role="group">
                <a href="orders.php?filter=active" 
                   class="btn <?= ($filter === 'active') ? 'btn-warning fw-bold' : 'btn-outline-secondary'; ?>">
                    🔥 Active Orders
                </a>
                <a href="orders.php?filter=completed" 
                   class="btn <?= ($filter === 'completed') ? 'btn-success fw-bold' : 'btn-outline-secondary'; ?>">
                    ✅ Completed
                </a>
                <a href="orders.php?filter=all" 
                   class="btn <?= ($filter === 'all') ? 'btn-dark fw-bold' : 'btn-outline-secondary'; ?>">
                    📋 All Orders
                </a>
            </div>
        </div>

        <div class="col-12 col-md-4 text-md-end">
            <div class="bg-white p-2 px-3 rounded-3 shadow-sm border d-inline-block w-100 w-md-auto">
                <span class="text-muted small text-uppercase fw-bold d-block">Today's Revenue</span>
                <span class="fs-4 fw-bold text-success">RM <?= number_format($today_revenue, 2); ?></span>
            </div>
        </div>
    </div>

    <?php
    if (!empty($orders)): 
        foreach ($orders as $order): 
    ?>

        <!-- Individual Order Card -->
        <div class="card order-card shadow-sm border-0 rounded-3 mb-4 overflow-hidden">
            
            <!-- Card Header (Date & Status Only) -->
            <div class="card-header bg-white p-3 p-md-4 border-bottom d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="text-muted small fw-bold">
                        📅 <?= date('d M Y, h:i A', strtotime($order['created_at'])); ?>
                    </span>
                </div>

                <!-- Status Select Dropdown -->
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-bold small text-muted">Status:</span>
                    <form action="orders.php?filter=<?= urlencode($filter); ?>" method="POST" class="m-0">
                        <input type="hidden" name="order_id" value="<?= $order['order_id']; ?>">
                        <input type="hidden" name="update_status" value="1">
                        
                        <select name="status" onchange="this.form.submit()" class="form-select form-select-sm fw-bold border-2 
                            <?= $order['status'] == 'Completed' ? 'border-success text-success' : ''; ?>
                            <?= $order['status'] == 'Preparing' ? 'border-primary text-primary' : ''; ?>
                            <?= $order['status'] == 'Ready' ? 'border-info text-info' : ''; ?>
                            <?= $order['status'] == 'Pending' ? 'border-warning text-dark' : ''; ?>">
                            
                            <option value="Pending" <?= $order['status'] == 'Pending' ? 'selected' : ''; ?>>🟡 Pending</option>
                            <option value="Preparing" <?= $order['status'] == 'Preparing' ? 'selected' : ''; ?>>🟠 Preparing</option>
                            <option value="Ready" <?= $order['status'] == 'Ready' ? 'selected' : ''; ?>>🟢 Ready for Pickup</option>
                            <option value="Completed" <?= $order['status'] == 'Completed' ? 'selected' : ''; ?>>✅ Completed</option>
                        </select>
                    </form>
                </div>

            </div>

            <!-- Card Body -->
            <div class="card-body p-3 p-md-4">
                <div class="row g-4">
                    
                    <!-- Customer Info Column -->
                    <div class="col-12 col-md-4 border-end-md">
                        <h6 class="text-muted text-uppercase fw-bold mb-3 small">Customer Info</h6>
                        <p class="mb-1"><strong>Name:</strong> <?= htmlspecialchars($order['customer_name']); ?></p>
                        <p class="mb-1">
                            <strong>Phone:</strong> 
                            <a href="tel:<?= htmlspecialchars($order['phone']); ?>" class="text-decoration-none fw-bold">
                                📞 <?= htmlspecialchars($order['phone']); ?>
                            </a>
                        </p>
                        
                        <?php if (!empty($order['notes'])): ?>
                            <div class="mt-3 p-2 bg-light rounded border border-warning">
                                <small class="fw-bold d-block text-warning">Special Instructions:</small>
                                <span class="small text-dark fst-italic">"<?= htmlspecialchars($order['notes']); ?>"</span>
                            </div>
                        <?php endif; ?>

                        <div class="mt-3">
                            <span class="text-muted small d-block">Total Paid:</span>
                            <h3 class="fw-bold text-success mb-0">RM <?= number_format($order['total'], 2); ?></h3>
                        </div>
                    </div>

                    <!-- Items List Column -->
                    <div class="col-12 col-md-8">
                        <h6 class="text-muted text-uppercase fw-bold mb-3 small">Ordered Items</h6>
                        
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Item</th>
                                        <th>Sauce</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-end">Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($order['items'] as $item): ?>
                                        <tr>
                                            <td class="fw-bold"><?= htmlspecialchars($item['product_name']); ?></td>
                                            <td><span class="badge bg-secondary"><?= htmlspecialchars($item['sauce']); ?></span></td>
                                            <td class="text-center fw-bold"><?= $item['quantity']; ?></td>
                                            <td class="text-end fw-bold">RM <?= number_format($item['price'], 2); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                    </div>

                </div>
            </div>

        </div>

    <?php 
        endforeach; 
    else: 
    ?>

        <!-- Empty State -->
        <div class="text-center py-5 bg-white rounded-3 shadow-sm my-4">
            <div class="display-1 mb-3">📭</div>
            <h3 class="fw-bold">No orders found</h3>
            <p class="text-muted">There are currently no orders in this view.</p>
        </div>

    <?php endif; ?>

</div>

<!-- Audio Notification File -->
<audio id="orderNotification" src="https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3" preload="auto"></audio>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Real-Time Auto Refresh & Notification Script -->
<script>
    let currentOrderCount = <?= count($orders); ?>;
    let currentFilter = "<?= htmlspecialchars($filter); ?>";

    setInterval(() => {
        fetch('orders.php?filter=' + currentFilter)
            .then(response => response.text())
            .then(html => {
                let parser = new DOMParser();
                let doc = parser.parseFromString(html, 'text/html');
                let newOrderCount = doc.querySelectorAll('.order-card').length;

                if (newOrderCount > currentOrderCount) {
                    document.getElementById('orderNotification').play();
                    
                    setTimeout(() => {
                        alert("🔔 NEW ORDER RECEIVED!");
                        window.location.reload();
                    }, 500);
                }
            })
            .catch(err => console.log('Checking orders...', err));
    }, 10000);
</script>
</body>
</html>