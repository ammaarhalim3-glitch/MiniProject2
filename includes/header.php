<?php session_start(); ?>

<!DOCTYPE html>
    
    <head>
        <title>Mini Project 2 Assignment</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
              rel="stylesheet">
    </head>

    <body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
    <span class="navabr-brand">File Submission</span>
    
        <?php if(isset($_SESSION['user'])):  ?>
        <div class = "ms-auto">

        <?php if($_SESSION['user']['role']=="admin"): ?>
        <a href = "../users/manage_users.php" class = "btn btn-warning btn-sm">Manage Users</a>
        <?php endif; ?>

        <a href = "../users/logout.php" class = "btn btn-danger btn-sm">Logout</a>
        </div>
        <?php endif; ?>
    </nav>

    <div class="container mt-4">