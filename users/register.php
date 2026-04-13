     <?php
include "../config/db.php";

if($_POST) {
    $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);    
    $stmt = $pdo->prepare("INSERT INTO users VALUES(NULL, ?, ?, ?, ?)");
    $stmt ->execute([
        $_POST['name'],
        $_POST['email'],
        $hash,
        $_POST['role']
    ]);
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Register | File Submission System</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>

    <body class="bg-light">
        <div class="container mt-5" style="max-width:460px">
            <div class="text-center mb-4">
                <h2 class="fw-bold">File Submission System</h2>
                <p class="text-muted">Mini Project 2</p>
            </div>

            <div class="card shadow p-4">
                <h5 class="mb-3 text-center">Create Account</h5>

                <form method="POST">
                    <input class="form-control mb-3" name="name" placeholder="Full Name" required>
                    <input class="form-control mb-3" name="email" type="email" placeholder="Email" required>
                    <input class="form-control mb-3" name="password" type="password" placeholder="Password" required>
                    
                    <select class="form-control mb-3" name="role">
                        <option value="student">Student</option>
                        <option value="admin">Admin</option>
                    </select>
                    <button class="btn btn-primary w-100 mb-2">Register</button>

                    <div class="text-center">
                        <a href="login.php">Already have an account? Login</a>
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