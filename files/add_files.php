<?php
include "../config/db.php";
session_start();

if (!isset($_SESSION['user'])) {
    die("Access denied");
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['file']) || $_FILES['file']['error'] !== 0) {
        $error = "No file selected or upload error.";
    } else {
        if ($_FILES['file']['size'] > 2000000) {
            $error = "File size must be below 2MB.";
        } elseif (strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION)) !== "pdf") {
            $error = "Only PDF files are allowed.";
        }

        if ($error === "") {
            $newName = uniqid() . ".pdf";
            $targetPath = "../uploads/" . $newName;

            move_uploaded_file($_FILES['file']['tmp_name'], $targetPath);
            $stmt = $pdo->prepare("INSERT INTO files (user_id, original_name, stored_name, file_path, file_size) VALUES (?,?,?,?,?)");
            $stmt->execute([
                $_SESSION['user']['id'],
                $_FILES['file']['name'],
                $newName,
                "uploads/" . $newName,
                $_FILES['file']['size']
            ]);

            header("Location: view_files.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Upload File</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3>Upload PDF File</h3>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="card p-4">

    <input type="file" name="file" class="form-control mb-1" accept=".pdf" required>

    <div class="mb-3">
        <small class="text-muted">
             PDF only • Maximum 2MB
        </small>
    </div>

    <div id="fileWarning" class="alert d-none"></div>

    <button class="btn btn-primary" id="uploadBtn">Upload</button>
    <a href="view_files.php" class="btn btn-secondary mt-2">Back</a>
</form>

<script>
document.querySelector('input[name="file"]').addEventListener('change', function () {
    const file = this.files[0];
    const warning = document.getElementById('fileWarning');
    const btn = document.getElementById('uploadBtn');

    warning.classList.add('d-none');
    warning.textContent = '';
    btn.disabled = false;

    if (!file) return;

    const isPDF = file.name.toLowerCase().endsWith('.pdf');
    const isTooBig = file.size > 2 * 1024 * 1024;

    if (!isPDF && isTooBig) {
        warning.textContent = '⚠️ File must be PDF only and size must not exceed 2MB!';
        warning.classList.remove('d-none', 'alert-success');
        warning.classList.add('alert-danger');
        btn.disabled = true;

    } else if (!isPDF) {
        warning.textContent = '⚠️ Only PDF files are allowed!';
        warning.classList.remove('d-none', 'alert-success');
        warning.classList.add('alert-danger');
        btn.disabled = true;

    } else if (isTooBig) {
        const sizeMB = (file.size / 1024 / 1024).toFixed(2);
        warning.textContent = '⚠️ File size ' + sizeMB + 'MB exceeds the 2MB limit!';
        warning.classList.remove('d-none', 'alert-success');
        warning.classList.add('alert-danger');
        btn.disabled = true;

    } else {
        const sizeMB = (file.size / 1024 / 1024).toFixed(2);
        warning.textContent = '✅ File ' + file.name + ' (' + sizeMB + 'MB) is ready to upload!';
        warning.classList.remove('d-none', 'alert-danger');
        warning.classList.add('alert-success');
        btn.disabled = false;
    }
});
</script>

</body>
</html>