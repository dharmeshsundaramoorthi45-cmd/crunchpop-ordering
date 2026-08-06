<?php
session_start();

// Redirect to menu if cart is empty
if (empty($_SESSION['cart'])) {
    header("Location: menu.php");
    exit();
}

// Calculate cart total
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}

$page_title = "Checkout";
require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>

<div class="container my-4 my-md-5" style="max-width: 700px;">
    
    <div class="card shadow border-0 rounded-3">
        <div class="card-body p-4 p-md-5">

            <h2 class="text-center fw-bold mb-4">📋 Customer Details</h2>

            <!-- Order Summary Quick Glance -->
            <div class="alert alert-warning d-flex justify-content-between align-items-center mb-4 rounded-3">
                <div>
                    <strong class="d-block">Order Summary</strong>
                    <span class="text-muted small"><?= count($_SESSION['cart']); ?> item(s) in cart</span>
                </div>
                <h3 class="fw-bold text-dark mb-0">RM <?= number_format($total, 2); ?></h3>
            </div>

            <!-- Customer Details Form -->
            <form action="success.php" method="POST">

                <!-- Customer Name Input -->
                <div class="mb-3">
                    <label for="name" class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           class="form-control form-control-lg" 
                           placeholder="e.g. Dharmesh" 
                           required>
                </div>

                <!-- Phone Number Input -->
                <div class="mb-3">
                    <label for="phone" class="form-label fw-bold">Phone Number <span class="text-danger">*</span></label>
                    <input type="tel" 
                           id="phone" 
                           name="phone" 
                           class="form-control form-control-lg" 
                           placeholder="e.g. 012-3456789" 
                           required>
                </div>

                <!-- Order Notes / Special Instructions -->
                <div class="mb-4">
                    <label for="notes" class="form-label fw-bold">Special Instructions <span class="text-muted font-normal">(Optional)</span></label>
                    <textarea id="notes" 
                              name="notes" 
                              rows="3" 
                              class="form-control" 
                              placeholder="e.g. Extra napkins, less ice for drinks..."></textarea>
                </div>

                <!-- Action Buttons -->
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-warning btn-lg fw-bold py-3 shadow-sm">
                        ✅ Place Order (RM <?= number_format($total, 2); ?>)
                    </button>
                    <a href="cart.php" class="btn btn-outline-secondary btn-lg">
                        ⬅️ Back to Cart
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

<?php require_once 'includes/footer.php'; ?>