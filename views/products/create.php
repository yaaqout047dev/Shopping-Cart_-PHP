<?php require_once('../../inc/header.php'); ?>
  
  
  <div class="container flex-grow-1">
    <div class="form-container">
      <h2>Create a New Product
      </h2>
      <form action="../../handlers/products/create.php" method="POST">

        <div class="mb-3">
          <label for="name" class="form-label">Name : </label>
          <input 
            type="text" 
            class="form-control"
            name="name" 
            placeholder="product name"
          >
        </div>

        <div class="mb-3">
          <label for="old_price" class="form-label"><del>Old Price : </del></label>
          <input 
            type="number" 
            class="form-control" 
            name="old_price" 
            placeholder="old Price"
          >
        </div>

        <div class="mb-3">
          <label for="new_price" class="form-label">New Price : </label>
          <input 
            type="number" 
            class="form-control" 
            name="new_price" 
            placeholder="new Price"
          >
        </div>

        <div class="mb-3">
          <label for="phone" class="form-label">Description : </label>
          <input 
            type="text" 
            class="form-control" 
            name="description" 
            placeholder="product description"
          >
        </div>

        <div class="mb-3">
        <label for="type" class="form-label">Product Type : </label>
        <select name="type" class="form-control">
          <option value="best-sales">Best-sales</option>
          <option value="new">New</option>
        </select>
        </div>
        

        <div class="d-grid">
          <button type="submit" class="btn btn-primary btn-lg">Submit</button>
        </div>
      </form>
    </div>
  </div>


  <?php require_once('../../inc/footer.php'); ?>