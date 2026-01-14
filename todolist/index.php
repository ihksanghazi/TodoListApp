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