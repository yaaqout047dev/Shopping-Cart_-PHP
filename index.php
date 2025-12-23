<?php require_once ('inc/header.php'); ?>

        <!-- Header-->
        <header class="bg-dark py-5">
            <div class="container px-4 px-lg-5 my-5">
                <div class="text-center text-white">
                    <h1 class="display-4 fw-bolder">Shop in style</h1>
                    <p class="lead fw-normal text-white-50 mb-0">With this shop homepage template</p>
                </div>
            </div>
        </header>
        <!-- Section-->
        <section class="py-5 flex-grow-1">
            <div class="container px-4 px-lg-5 mt-5">
                <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
                    <?php foreach(getAllProducts() as $product): ?>
                  <div class="col mb-5">
                        <div class="card h-100">
                            <!-- Sale badge-->
                            <div class="badge bg-danger text-white position-absolute" style="top: 0.5rem; left: 0.5rem">  <form action="handlers/products/delete.php" method="POST" >
                  <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                  <button type="submit" class="bg-transparent border-0 text-light">Delete</button>
                </form></div>
                            <div class="badge bg-warning position-absolute" style="top: 0.5rem; right: 0.5rem"><a href="views/products/edit.php?id=<?php echo $product['id']; ?>" class="text-dark text-decoration-none">Edit</a></div>
                          
                            <!-- Product image-->
                            <img class="card-img-top" src="https://dummyimage.com/450x300/dee2e6/6c757d.jpg" alt="..." />
                            <!-- Product details-->
                            <div class="card-body p-4">
                                <div class="text-center">
                                    <!-- Product name-->
                                    <h5 class="fw-bolder"><?php echo $product['name'] ?></h5>
                                    <!-- Product reviews-->
                                    <div class="d-flex justify-content-center small text-warning mb-2">
                                        <div class="bi-star-fill"></div>
                                        <div class="bi-star-fill"></div>
                                        <div class="bi-star-fill"></div>
                                        <div class="bi-star-fill"></div>
                                        <div class="bi-star-fill"></div>
                                    </div>
                                    <!-- Product price-->
                                    <span class="text-muted text-decoration-line-through"><?php echo $product['old_price'] ?></span>
                                    $<?php echo $product['new_price'] ?>
                                    <p><?php echo $product['description'] ?></p>
                                </div>
                            </div>
                            <!-- Product actions-->
                            <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                                <div class="text-center">
                                  <form action="handlers/cart/shoppingCart.php" method="POST" style="display:inline;">
                                    <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                    <button type="submit" class="btn btn-outline-dark mt-auto">Add to cart</button>
                                  </form>
                                </div>
                            </div>
                            
                        </div>
                        
                    </div>
                    <?php endforeach;?>
                </div>
            </div>
        </section>
<?php require_once ('inc/footer.php'); ?>