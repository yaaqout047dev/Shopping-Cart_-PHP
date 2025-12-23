<?php require_once('../../inc/header.php'); ?>


<?php 
$id= (int) $_GET['id'];

$products = getAllProducts();

$product = false;

foreach($products as $prod){
  if($prod['id'] == $id){
    $product = $prod;
  }
}
?>


  <div class="container flex-grow-1">
    <div class="form-container">
      <h2>Edit This Product
      </h2>
      <form action="../../handlers/products/update.php" method="POST">
        <input type="hidden" id='id' name="id" class="form-control" value="<?=  $product['id'] ?>">
        <div class="mb-3">
          <label for="name" class="form-label">Name : </label>
          <input 
            type="text" 
            class="form-control"
            name="name" 
            placeholder="product name"
            value="<?= $product['name'] ?>"
          >
        </div>

        <div class="mb-3">
          <label for="old_price" class="form-label text-muted"><del>Old Price : </del></label>
          <input 
            type="number" 
            class="form-control" 
            name="old_price" 
            placeholder="old Price"
            value="<?= $product['old_price'] ?>"
          >
        </div>

        <div class="mb-3">
          <label for="new_price" class="form-label">New Price : </label>
          <input 
            type="number" 
            class="form-control" 
            name="new_price" 
            placeholder="new Price"
            value="<?= $product['new_price'] ?>"
          >
        </div>

        <div class="mb-3">
          <label for="phone" class="form-label">Description : </label>
          <input 
            type="text" 
            class="form-control" 
            name="description" 
            placeholder="product description"
            value="<?= $product['description'] ?>"
          >
        </div>

        <div class="mb-3">
        <label for="type" class="form-label">Product Type : </label>
        <select name="type" class="form-control">
          <option value="best-sales" <?= $product['type'] == 'best-sales' ? 'selected' : '' ?> >Best-sales</option>
          <option value="new" <?= $product['type'] == 'new' ? 'selected' : '' ?> >New</option>
        </select>
        </div>
        

        <div class="d-grid">
          <button type="submit" class="btn btn-primary btn-lg">Submit</button>
        </div>
      </form>
    </div>
  </div>


  <?php require_once('../../inc/footer.php'); ?>