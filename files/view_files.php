<?php
include "../includes/header.php";
include "../config/db.php";
$user = $_SESSION['user'];

$stmt = $user['role'] == "admin"
    ? $pdo->query("SELECT files.*, users.name FROM files JOIN users ON users.id = files.user_id")
    : $pdo->prepare("SELECT * FROM files WHERE user_id = ?");
if ($user['role'] == "student") $stmt->execute([$user['id']]);
?>

<h3>Files</h3>

<?php if ($user['role'] == "student"): ?>
    <a href="add_files.php" class="btn btn-primary mb-2">Upload</a>
<?php endif; ?>

<input class="form-control mb-3" id="search" placeholder="Search files...">

<small class="text-muted" id="searchInfo"></small>

<table class="table mt-2" id="filesTable">
    <thead>
        <tr>
            <?php if ($user['role'] == "admin"): ?>
                <th>Uploaded By</th>
            <?php endif; ?>
            <th>File</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody id="filesBody">
        <?php foreach ($stmt as $f): ?>
        <tr>
            <?php if ($user['role'] == "admin"): ?>
                <td><?= htmlspecialchars($f['name']) ?></td>
            <?php endif; ?>
            <td class="fileName"><?= htmlspecialchars($f['original_name']) ?></td>
            <td>
                <a href="../<?= $f['file_path'] ?>" class="btn btn-success btn-sm">Download</a>
                <?php if ($user['role'] == "admin" || $f['user_id'] == $user['id']): ?>
                    <a href="delete_files.php?id=<?= $f['id'] ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Are you sure you want to delete this file?')">Delete</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div id="noResult" class="alert alert-warning d-none">
    No files found matching "<span id="searchKeyword"></span>"
</div>

<script>
document.getElementById('search').addEventListener('keyup', function () {
    const keyword = this.value.toLowerCase();
    const rows = document.querySelectorAll('#filesBody tr');
    let visibleCount = 0;

    rows.forEach(row => {
        const fileName = row.querySelector('.fileName').textContent.toLowerCase();

        if (fileName.includes(keyword)) {
            row.style.display = '';       
            visibleCount++;
        } else {
            row.style.display = 'none';   
        }
    });

    const info = document.getElementById('searchInfo');
    const noResult = document.getElementById('noResult');
    const keyword_display = document.getElementById('searchKeyword');

    if (keyword === '') {
        info.textContent = '';
        noResult.classList.add('d-none');
    } else if (visibleCount === 0) {
        info.textContent = '';
        keyword_display.textContent = this.value;
        noResult.classList.remove('d-none');
    } else {
        info.textContent = visibleCount + ' file(s) found';
        noResult.classList.add('d-none');
    }
});
</script>

<?php include "../includes/footer.php"; ?>