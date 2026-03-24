<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

require_once("../config/db.php");

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $conn->query("DELETE FROM reviews WHERE id=$id");
}

header("Location: view_reviews.php");
