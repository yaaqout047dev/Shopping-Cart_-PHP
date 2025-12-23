<?php require_once('inc/header.php'); ?>
<?php

$cart = $_SESSION['cart'] ?? [];
$totalPrice = 0;
?>



<!-- Header-->
<header class="bg-dark py-5">
    <div class="container px-4 px-lg-5 my-5">
        <div class="text-center text-white">
            <h1 class="display-4 fw-bolder">Shop in style</h1>
            <p class="lead fw-normal text-white-50 mb-0">With this shopping cart page template</p>
        </div>
    </div>
</header>
<!-- Section-->

<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <div class="row">
            <div class="col-12">
                <?php if (empty($cart)): ?>
                    <p class="text-center">Your cart is empty.</p>
                <?php else: ?>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Product</th>
                            <th scope="col">Price</th>
                            <th scope="col">Quantity</th>
                            <th scope="col">Total</th>
                            <th scope="col">Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart as $index => $item): 
                            $itemTotal = $item['price'] * $item['quantity'];
                            $totalPrice += $itemTotal;
                        ?>
                        <tr>
                            <th scope="row"><?php echo $index + 1; ?></th>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td>$<?php echo number_format($item['price'], 2); ?></td>
<td>
    <form action="handlers/cart/update_quantity.php" method="POST" style="display: inline;">
        <input type="hidden" name="index" value="<?php echo $index; ?>">
        <input 
            type="number" 
            name="quantity" 
            value="<?php echo $item['quantity']; ?>" 
            min="1" 
            max="99" 
            style="width: 60px; text-align: center;"
            onchange="this.form.submit()"
        >
    </form>
</td>
                            <td>$<?php echo number_format($itemTotal, 2); ?></td>
                            <td>
                                <a href="handlers/cart/remove.php?index=<?php echo $index; ?>" 
                                  class="btn btn-danger btn-sm" 
                                  onclick="return confirm('Are you sure you want to remove this item?');">
                                                  Delete
                                  </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <tr>
                            <td colspan="4" class="text-end"><strong>Total:</strong></td>
                            <td><strong>$<?php echo number_format($totalPrice, 2); ?></strong></td>
                            <td>
                                <a href="checkout.php" class="btn btn-primary">Checkout</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php require_once('inc/footer.php'); ?>


