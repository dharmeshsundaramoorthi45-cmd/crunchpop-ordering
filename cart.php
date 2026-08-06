<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle Add to Cart Action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    
    if ($_POST['action'] === 'add') {
        $item_name = $_POST['item_title'] ?? 'Custom Item';
        $price = (float)($_POST['price'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 1);
        
        // Handle array of checked sauces
        if (!empty($_POST['sauce']) && is_array($_POST['sauce'])) {
            $sauce_str = implode(', ', $_POST['sauce']);
        } else {
            $sauce_str = 'No Sauce Selected';
        }

        $_SESSION['cart'][] = [
            'name'     => $item_name,
            'price'    => $price,
            'sauce'    => $sauce_str,
            'quantity' => $quantity
        ];

        header("Location: cart.php");
        exit();
    }

    // Handle Item Removal
    if ($_POST['action'] === 'remove' && isset($_POST['index'])) {
        $index = (int)$_POST['index'];
        if (isset($_SESSION['cart'][$index])) {
            array_splice($_SESSION['cart'], $index, 1);
        }
        header("Location: cart.php");
        exit();
    }
}

$page_title = "Your Shopping Cart";
require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>

<div class="container my-4 my-md-5" style="max-width: 700px;">
    <h2 class="fw-bold mb-4">🛒 Your Order Cart</h2>

    <?php if (!empty($_SESSION['cart'])): ?>
        <div class="card shadow-sm border-0 rounded-3 mb-4">
            <ul class="list-group list-group-flush">
                <?php 
                $grand_total = 0;
                foreach ($_SESSION['cart'] as $index => $item): 
                    $item_total = $item['price'] * $item['quantity'];
                    $grand_total += $item_total;
                ?>
                    <li class="list-group-item p-3 d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="fw-bold mb-1"><?= htmlspecialchars($item['name']); ?></h6>
                            <span class="badge bg-warning text-dark me-2">Sauces: <?= htmlspecialchars($item['sauce']); ?></span>
                            <span class="small text-muted">Qty: <?= $item['quantity']; ?> × RM <?= number_format($item['price'], 2); ?></span>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span class="fw-bold text-success">RM <?= number_format($item_total, 2); ?></span>
                            <form action="cart.php" method="POST" class="m-0">
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="index" value="<?= $index; ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger border-0">🗑️</button>
                            </form>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="card-footer bg-white p-3 d-flex justify-content-between align-items-center border-top">
                <span class="fs-5 fw-bold">Total Amount:</span>
                <span class="fs-4 fw-bold text-success">RM <?= number_format($grand_total, 2); ?></span>
            </div>
        </div>

        <div class="d-flex flex-column flex-sm-row justify-content-between gap-2">
            <a href="menu.php" class="btn btn-outline-secondary fw-bold">⬅️ Back to Menu</a>
            <a href="checkout.php" class="btn btn-warning btn-lg fw-bold px-4">Proceed to Checkout ➡️</a>
        </div>

    <?php else: ?>
        <div class="text-center py-5 bg-white rounded-3 shadow-sm">
            <div class="display-1 mb-3">🛒</div>
            <h4 class="fw-bold">Your cart is empty</h4>
            <p class="text-muted mb-4">Select your delicious food items from the menu to continue.</p>
            <a href="menu.php" class="btn btn-warning fw-bold px-4 py-2">Go to Menu</a>
        </div>
    <?php endif; ?>

</div>

<?php require_once 'includes/footer.php'; ?>