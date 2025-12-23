


<?php require_once('../../inc/header.php'); ?>

<div class="container flex-grow-1">
    <div class="form-container text-center border border-2 border-primary-subtle rounded-3 p-3 position-absolute top-50 start-50 translate-middle w-50">
        <h2 class="mb-4">My Profile</h2>


        <div class="mb-4">
            <img 
                src="../../assets/user image.png" 
                alt="Profile Picture" 
                class="rounded-circle img-fluid"
                style="width: 120px; height: 120px; object-fit: cover; border: 3px solid #0d6efd;"
            >
        </div>

    
        <div class="text-start" style="max-width: 400px; margin: 0 auto;">
            <div class="mb-3">
                <label class="form-label fw-bold">Full Name:</label>
                <p class="form-control-plaintext"><?= htmlspecialchars($_SESSION['user']['name'] ?? 'N/A') ?></p>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Email:</label>
                <p class="form-control-plaintext"><?= htmlspecialchars($_SESSION['user']['email'] ?? 'N/A') ?></p>
            </div>
        </div>

        <div class="mt-4">
            <a href="/task-8/index.php" class="btn btn-outline-primary">Back to Home</a>
        </div>
    </div>
</div>

<?php require_once('../../inc/footer.php'); ?>