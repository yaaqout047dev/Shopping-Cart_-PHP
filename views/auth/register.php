<?php require_once('../../inc/header.php'); ?>

  <div class="container flex-grow-1">
    <div class="form-container">
      <h2>Register </h2>
      <form action="../../handlers/auth/register.php" method="POST">

        <div class="mb-3">
          <label for="name" class="form-label">Name : </label>
          <input 
            type="text" 
            class="form-control"
            name="name" 
            placeholder="Enter your name"
          >
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Email : </label>
          <input 
            type="email" 
            class="form-control" 
            name="email" 
            placeholder="example@email.com"
          >
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input 
            type="password" 
            class="form-control" 
            name="password" 
            placeholder="Enter your password"
          >
        </div>

        <div class="mb-4">
          <label for="confirm_password" class="form-label">Confirm Password : </label>
          <input 
            type="password" 
            class="form-control" 
            name="confirm_password" 
            minlength="6"
            placeholder="Confirm Your Password"
          >
        </div>

        <div class="d-grid">
          <button type="submit" class="btn btn-primary btn-lg">Submit</button>
        </div>
      </form>
    </div>
  </div>

<?php require_once('../../inc/footer.php'); ?>