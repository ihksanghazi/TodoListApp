<?php
session_start();
include '../layouts/header.php';
?>

<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="card p-4 shadow" style="width:360px">
        <h4 class="text-center mb-3">Login</h4>

        <!-- FLASH MESSAGE ERROR -->
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= $_SESSION['error']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php unset($_SESSION['error']);
        endif; ?>

        <form action="login_process.php" method="POST">
            <input
                type="text"
                name="username"
                class="form-control mb-2"
                placeholder="Username"
                required>

            <input
                type="password"
                name="password"
                class="form-control mb-3"
                placeholder="Password"
                required>

            <button class="btn btn-primary w-100">Login</button>
        </form>

        <p class="text-center mt-3 mb-0">
            Belum punya akun?
            <a href="register.php">Register</a>
        </p>
    </div>
</div>

<?php include '../layouts/footer.php'; ?>