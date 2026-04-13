<?php
include "../config/db.php";
session_start();

$id = $_GET['id'];
$user = $_SESSION['user'];

$stmt = $pdo->prepare("SELECT user_id FROM files WHERE id=?");
$stmt->execute([$id]);
$f = $stmt->fetch();

if($user['role'] === "admin" || $f['user_id'] == $user['id']) {
    $pdo->prepare("DELETE FROM files WHERE id=?")->execute([$id]);
}
header("Location: view_files.php");