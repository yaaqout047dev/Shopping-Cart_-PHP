<?php require_once('inc/header.php'); ?>


<?php

$cart = $_SESSION['cart'] ?? [];
$totalPrice = 0;
if (!empty($cart)) {
    foreach ($cart as $item) {
        $totalPrice += $item['price'] * $item['quantity'];
    }
}
?>

<!-- Header-->
<header class="bg-dark py-5">
    <div class="container px-4 px-lg-5 my-5">
        <div class="text-center text-white">
            <h1 class="display-4 fw-bolder">Shop in style</h1>
            <p class="lead fw-normal text-white-50 mb-0">With this shop checkout page template</p>
        </div>
    </div>
</header>
<!-- Section-->
<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <div class="row">
            <div class="col-4">
                <div class="border p-2">

<div class="products">
    <?php if (empty($cart)): ?>
        <p class="text-muted">Your cart is empty.</p>
    <?php else: ?>
        <ul class="list-unstyled">
            <?php foreach ($cart as $item): 
                $itemTotal = $item['price'] * $item['quantity'];
            ?>
                <li class="border p-2 my-1">
                    <?php echo htmlspecialchars($item['name']); ?> -
                    <span class="text-success mx-2">
                        <?php echo $item['quantity']; ?> × $<?php echo number_format($item['price'], 2); ?>
                        = $<?php echo number_format($itemTotal, 2); ?>
                    </span>
                </li>
            <?php endforeach; ?>
        </ul>
        <h3 class="mt-3">Total: $<?php echo number_format($totalPrice, 2); ?></h3>
    <?php endif; ?>
</div>

                </div>
            </div>
            <div class="col-8">
              <form action="handlers/orders/orderSave.php" method="POST" class="form border my-2 p-3">
    <div class="mb-3">
        <label for="name">Name</label>
        <input type="text" name="name" id="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="email">Email</label>
        <input type="email" name="email" id="email" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="address">Address</label>
        <input type="text" name="address" id="address" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="phone">Phone</label>
        <input type="text" name="phone" id="phone" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="notes">Notes</label>
        <input type="text" name="notes" id="notes" class="form-control">
    </div>
    <div class="mb-3">
        <input type="submit" value="Send" class="btn btn-success">
    </div>
</form>
            </div>
        </div>
    </div>
</section>

<?php require_once('inc/footer.php'); ?>