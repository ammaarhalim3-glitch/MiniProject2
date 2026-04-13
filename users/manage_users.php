<?php
include "../includes/header.php";
include "../config/db.php";

//only admin access
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die("Access denied");
}


if (isset($_GET['delete']) && $_GET['delete'] != $_SESSION['user']['id']) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: manage_users.php");
    exit;
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Manage Users</h3>
    <a href="../files/view_files.php" class="btn btn-secondary">
        ← Back to Files
    </a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th width="60">ID</th>
            <th>Name</th>
            <th>Email</th>
            <th width="100">Role</th>
            <th width="120">Action</th>
        </tr>
    </thead>
    <tbody>

        <?php
        $users = $pdo->query("SELECT id, name, email, role FROM users");

        foreach ($users as $u):
        ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= htmlspecialchars($u['name']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= $u['role'] ?></td>
            <td>
                <?php if ($u['id'] != $_SESSION['user']['id']): ?>
                    <a href="?delete=<?= $u['id'] ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Are you sure you want to delete this user?')">
                        Delete
                    </a>
                <?php else: ?>
                    <span class="text-muted">You</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>

    </tbody>
</table>

<?php include "../includes/footer.php"; ?>