<?php
$activePage = 'dashboard';

include '../auth/auth_check.php';
include '../layouts/header.php';
include '../layouts/navbar.php';
?>

<div class="container mt-4">
    <div class="card shadow p-4">
        <h4 class="mb-2">Dashboard</h4>
        <p class="text-muted">
            Selamat datang kembali, <strong><?= $_SESSION['name']; ?></strong> 👋
        </p>

        <hr>

        <p>
            Dari sini kamu bisa mengelola todo list milikmu.
        </p>

        <a href="../todolist/index.php" class="btn btn-primary">
            Kelola Todo List
        </a>
    </div>
</div>

<?php include '../layouts/footer.php'; ?>