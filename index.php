<?php
require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>

<div class="container py-5">
    <div class="row align-items-center">

        <!-- Text Section -->
        <div class="col-lg-6 mb-4 mb-lg-0">
            <h1 class="display-4 fw-bold">
                🍗 Crispy Popcorn Chicken
            </h1>
            <p class="lead">
                Freshly cooked, crispy, juicy, and full of flavour.
                Order your favourite CrunchPop meal today!
            </p>
            <a href="menu.php" class="btn btn-warning btn-lg">
                Order Now
            </a>
        </div>

        <!-- Image Section -->
        <div class="col-lg-6 text-center">
            <img 
                src="assets/images/popcorn.jpeg" 
                class="img-fluid rounded-circle shadow hero-img" 
                alt="CrunchPop Popcorn Chicken"
            >
        </div>

    </div>
</div>

<?php 
require_once 'includes/footer.php'; 
?>