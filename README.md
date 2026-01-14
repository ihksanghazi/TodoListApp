# Todo List

## Database

```sql
CREATE DATABASE IF NOT EXISTS todolist;
USE todolist;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE todolists (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    is_done BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_user_todo
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
);
```

## Struktur Folder

- TodoListApp/
  - assets/
    - css/
      - `style.css`
  - auth/
    - `auth_check.php`
    - `login_process.php`
    - `login.php`
    - `logout.php`
    - `register_process.php`
    - `register.php`
  - config/
    - `koneksi.php`
  - dashboard/
    - `index.php`
  - layouts/
    - `footer.php`
    - `header.php`
    - `navbar.php`
  - todolist/
    - `delete.php`
    - `done.php`
    - `index.php`
    - `store.php`
  - `index.php`

## Code

`assets\css\style.css`

```css
body {
  background-color: #f4f6f9;
}

.card {
  border-radius: 14px;
}

.todo-done {
  text-decoration: line-through;
  color: gray;
}
```

`auth\auth_check.php`

```php
<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}
```

`auth\login_process.php`

```php
<?php
session_start();
include '../config/koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$user = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM users WHERE username='$username'")
);

if ($user && password_verify($password, $user['password'])) {

    $_SESSION['login'] = true;
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['name'] = $user['name'];

    header("Location: ../dashboard/index.php");
    exit;
} else {

    // simpan pesan error ke session
    $_SESSION['error'] = "Username atau password salah!";

    // kembali ke halaman login
    header("Location: login.php");
    exit;
}
```

`auth\login.php`

```php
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
```

`auth\logout.php`

```php
<?php
session_start();
session_destroy();
header("Location: login.php");
```

`auth\register_process.php`

```php
<?php
include '../config/koneksi.php';

$name = $_POST['name'];
$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

mysqli_query($conn, "
    INSERT INTO users (name, username, password)
    VALUES ('$name', '$username', '$password')
");

header("Location: login.php");
```

`auth\register.php`

```php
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
```

`config\koneksi.php`

```php
<?php
$conn = mysqli_connect("localhost", "root", "", "todolist");

if (!$conn) {
    die("Koneksi database gagal");
}
```

`dashboard\index.php`

```php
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
```

`layouts\footer.php`

```php
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    </body>

    </html>
```

`layouts\header.php`

```php
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Todo App</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
```

`layouts\navbar.php`

```php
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
```

`todolist\delete.php`

```php
<?php
include '../config/koneksi.php';
$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM todolists WHERE id=$id");
header("Location: index.php");
```

`todolist\done.php`

```php
<?php
include '../config/koneksi.php';
$id = $_GET['id'];

mysqli_query($conn, "UPDATE todolists SET is_done=1 WHERE id=$id");
header("Location: index.php");

```

`todolist\index.php`

```php
<?php
$activePage = 'todolist';

include '../auth/auth_check.php';
include '../config/koneksi.php';
include '../layouts/header.php';
include '../layouts/navbar.php';

$user_id = $_SESSION['user_id'];
$todos = mysqli_query($conn, "SELECT * FROM todolists WHERE user_id = $user_id ORDER BY id DESC");
?>

<div class="container mt-4">
    <div class="card shadow p-4">
        <h4 class="mb-3">Todo List</h4>

        <!-- FORM TAMBAH TODO -->
        <form action="store.php" method="POST" class="d-flex mb-4">
            <input
                type="text"
                name="title"
                class="form-control me-2"
                placeholder="Tulis todo baru..."
                required>
            <button class="btn btn-success">Tambah</button>
        </form>

        <!-- LIST TODO -->
        <?php if (mysqli_num_rows($todos) > 0): ?>
            <ul class="list-group">
                <?php while ($todo = mysqli_fetch_assoc($todos)): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="<?= $todo['is_done'] ? 'todo-done' : ''; ?>">
                            <?= htmlspecialchars($todo['title']); ?>
                        </span>

                        <div>
                            <?php if (!$todo['is_done']): ?>
                                <a
                                    href="done.php?id=<?= $todo['id']; ?>"
                                    class="btn btn-sm btn-warning"
                                    title="Tandai selesai">
                                    ✔
                                </a>
                            <?php endif; ?>

                            <a
                                href="delete.php?id=<?= $todo['id']; ?>"
                                class="btn btn-sm btn-danger"
                                onclick="return confirm('Hapus todo ini?')"
                                title="Hapus">
                                ✖
                            </a>
                        </div>
                    </li>
                <?php endwhile; ?>
            </ul>
        <?php else: ?>
            <div class="alert alert-info">
                Belum ada todo. Yuk tambahkan todo pertamamu! 🚀
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../layouts/footer.php'; ?>
```

`todolist\store.php`

```php
<?php
session_start();
include '../config/koneksi.php';

$title = $_POST['title'];
$user_id = $_SESSION['user_id'];

mysqli_query($conn, "
    INSERT INTO todolists (user_id, title)
    VALUES ($user_id, '$title')
");

header("Location: index.php");

```

`index.php`

```php
<?php
header("Location: auth/login.php");
exit;
```
