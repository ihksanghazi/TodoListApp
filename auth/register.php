<?php
session_start();
include '../layouts/header.php';
?>

<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="card p-4 shadow" style="width:360px">
        <h4 class="text-center mb-3">Register</h4>

        <form action="register_process.php" method="POST">
            <input
                type="text"
                name="name"
                class="form-control mb-2"
                placeholder="Nama lengkap"
                required>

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

            <button class="btn btn-success w-100">Daftar</button>
        </form>

        <p class="text-center mt-3 mb-0">
            Sudah punya akun?
            <a href="login.php">Login</a>
        </p>
    </div>
</div>

<?php include '../layouts/footer.php'; ?>