<?php 
session_start();
$page_title = "Menu";
require_once 'includes/header.php'; 
require_once 'includes/navbar.php'; 

// Available sauces list
$sauces = [
    "Original" => "🍗 Original",
    "Spicy"    => "🌶️ Korean Sauce",
    "Cheese"   => "🧀 Cheese Sauce",
    "BBQ"      => "🍖 BBQ Sauce",
    "Mixed"    => "🔥 Mixed Sauce"
];

// Menu items configuration array
$menu_items = [
    [
        'key'       => 'setA',
        'title'     => 'Set A',
        'desc'      => '🍗 Popcorn Chicken + Fries',
        'price'     => 6.00,
        'has_sauce' => true
    ],
    [
        'key'       => 'setB',
        'title'     => 'Set B',
        'desc'      => '🍗 Popcorn Chicken + Fries + 🫐 Blueberry Drink',
        'price'     => 8.00,
        'has_sauce' => true
    ],
    [
        'key'       => 'drink',
        'title'     => 'Blueberry Drink',
        'desc'      => '🫐 Refreshing blueberry drink',
        'price'     => 3.00,
        'has_sauce' => false
    ]
];
?>

<div class="container my-4 my-md-5">
    <h1 class="text-center mb-4 fw-bold">🍗 CrunchPop Menu</h1>

    <div class="row g-4 justify-content-center">
        <?php foreach ($menu_items as $item): ?>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card shadow-sm h-100 border-0 rounded-3">
                    <div class="card-body p-4 text-center d-flex flex-column justify-content-between">
                        
                        <!-- Item Header & Pricing -->
                        <div>
                            <h3 class="fw-bold mb-1"><?= htmlspecialchars($item['title']); ?></h3>
                            <p class="text-muted small mb-2"><?= htmlspecialchars($item['desc']); ?></p>
                            <h4 class="text-warning fw-bold mb-3">RM<?= number_format($item['price'], 2); ?></h4>
                        </div>

                        <!-- Order Form -->
                        <form action="cart.php" method="POST">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="item_key" value="<?= $item['key']; ?>">
                            <input type="hidden" name="item_title" value="<?= htmlspecialchars($item['title'] . ' (' . $item['desc'] . ')'); ?>">
                            <input type="hidden" name="price" value="<?= $item['price']; ?>">

                            <?php if ($item['has_sauce']): ?>
                                <label class="fw-bold mb-2 d-block text-start">Choose Sauce(s):</label>
                                <div class="text-start mb-3 bg-light p-3 rounded border">
                                    <?php foreach ($sauces as $val => $label): ?>
                                        <div class="form-check my-2">
                                            <input class="form-check-input" type="checkbox" name="sauce[]" value="<?= $val; ?>" id="<?= $item['key'] . '_' . $val; ?>">
                                            <label class="form-check-label w-100 user-select-none" style="cursor: pointer;" for="<?= $item['key'] . '_' . $val; ?>">
                                                <?= $label; ?>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="my-4"></div>
                            <?php endif; ?>

                            <!-- Quantity Selector -->
                            <div class="mb-3 d-flex align-items-center justify-content-center gap-2">
                                <label for="qty_<?= $item['key']; ?>" class="form-label mb-0 fw-bold">Qty:</label>
                                <input type="number" 
                                       id="qty_<?= $item['key']; ?>" 
                                       name="quantity" 
                                       value="1" 
                                       min="1" 
                                       max="10" 
                                       class="form-control text-center form-control-lg" 
                                       style="width: 80px;">
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-warning btn-lg w-100 fw-bold shadow-sm py-2">
                                🛒 Add to Cart
                            </button>
                        </form>

                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php 
require_once 'includes/footer.php'; 
?>