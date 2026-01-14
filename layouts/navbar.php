<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// default agar tidak error
$activePage = $activePage ?? '';
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
    <a class="navbar-brand" href="../dashboard/index.php">Todo App</a>

    <div class="collapse navbar-collapse">
        <ul class="navbar-nav me-auto">
            <li class="nav-item">
                <a
                    class="nav-link <?= ($activePage === 'dashboard') ? 'active' : ''; ?>"
                    href="../dashboard/index.php">
                    Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a
                    class="nav-link <?= ($activePage === 'todolist') ? 'active' : ''; ?>"
                    href="../todolist/index.php">
                    Todo List
                </a>
            </li>
        </ul>

        <span class="navbar-text text-white me-3">
            Halo, <?= $_SESSION['name'] ?? ''; ?>
        </span>

        <a href="../auth/logout.php" class="btn btn-danger btn-sm">
            Logout
        </a>
    </div>
</nav>