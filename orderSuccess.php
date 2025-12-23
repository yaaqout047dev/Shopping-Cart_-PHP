<?php require_once('inc/header.php'); ?>

<?php $order_id = $_GET['order_id'] ?? null;
?>



<!-- Header -->
<header class="bg-success py-5">
    <div class="container px-4 px-lg-5 my-5 text-center">
        <div class="text-white">
            <i class="fas fa-check-circle display-1 mb-3"></i>
            <h1 class="display-4 fw-bolder">Thank You!</h1>
            <p class="lead fw-normal text-white-75 mb-0">Your order has been placed successfully.</p>
            <?php if ($order_id): ?>
                <p class="mt-3"><strong>Order ID:</strong> #<?php echo htmlspecialchars($order_id); ?></p>
            <?php endif; ?>
        </div>
    </div>
</header>

<!-- Section -->
<section class="py-5">
    <div class="container px-4 px-lg-5 text-center">
        <div class="alert alert-success">
            <h4>What's next?</h4>
            <p>We’ve sent a confirmation email to your inbox.</p>
            <p>You can track your order using the Order ID above.</p>
        </div>

        <a href="index.php" class="btn btn-primary btn-lg mt-3">Continue Shopping</a>
    </div>
</section>

<?php require_once('inc/footer.php'); ?>