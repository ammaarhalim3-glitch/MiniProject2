<?php
include "../config/db.php";
session_start();

$q = "%" . $_GET['q'] . "%";
$user = $_SESSION['user'];

$stmt = $user['role'] == "admin"
    ? $pdo->prepare("SELECT * FROM files WHERE original_name LIKE ?")
    : $pdo->prepare("SELECT * FROM files WHERE user_id=? AND original_name LIKE ?");

$user['role'] == "admin" ? $stmt->execute([$q]) : $stmt->execute([$user['id'], $q]);

foreach ($stmt as $r) echo $r['original_name'] . "<br>";