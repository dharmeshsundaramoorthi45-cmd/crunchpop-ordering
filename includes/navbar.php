<?php
// Ensure session is available to count cart items
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Calculate total cart items count
$cart_count = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $cart_item) {
        $cart_count += $cart_item['quantity'];
    }
}

// Detect current page filename for active link highlighting
$current_page = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">

        <a class="navbar-brand fw-bold" href="index.php">
            🍗 CrunchPop
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav"
            aria-controls="navbarNav"
            aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'index.php') ? 'active' : ''; ?>" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'menu.php') ? 'active' : ''; ?>" href="menu.php">Menu</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'cart.php') ? 'active' : ''; ?>" href="cart.php">
                        🛒 Cart 
                        <?php if ($cart_count > 0): ?>
                            <span class="badge bg-warning text-dark rounded-pill ms-1"><?= $cart_count; ?></span>
                        <?php endif; ?>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'orders.php') ? 'active' : ''; ?>" href="admin/orders.php">
                        📋 Admin Orders
                    </a>
                </li>

            </ul>
        </div>

    </div>
</nav>