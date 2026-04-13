<?php
include "../config/db.php";
session_start();

if ($_POST) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$_POST['email']]);
    $u = $stmt->fetch();

    if($u && password_verify($_POST['password'], $u['password'])){
        $_SESSION['user'] = $u;
        header("Location: ../files/view_files.php");
        exit;
    } else {
        $error = "Invalid email or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Login | File Submission System</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light">
        <div class="container mt-5" style="max-width:420px">
            <div class="text-center mb-4">
                <h2 class="fw-bold">File Submission Sytem</h2>
                <p class="text-muted">Mini Project 2</p>
            </div>
            <div class="card shadow p-4">
                <h5 class="mb-3 text-center">Login</h5>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?=$error?></div>
                    <?php endif;?>

                    <form method="POST">
                        <input class="form-control mb-3" name="email" type="email" placeholder="Email" required>
                        <input class="form-control mb-3" name="password" type="password" placeholder="Password" required>

                        <button class="btn btn-success w-100 mb-2">Login</button>

                        <div class="text-center">
                            <a href="register.php">Create new account</a>
                        </div>
                    </form>
            </div>
            <footer class="text-center mt-4 text-muted">
                <hr>
                <small>© 2026 File Submission System</small>
            </footer>
        </div>
        
    </body>
</html>