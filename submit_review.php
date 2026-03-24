<?php
session_start();
require_once("config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$bookId = (int)($_POST['book_id'] ?? 0);
$rating = (int)($_POST['rating'] ?? 0);
$review = trim($_POST['review'] ?? '');

if (!$bookId || $rating < 1 || $rating > 5 || empty($review)) {
    header("Location: view_book.php?id=$bookId");
    exit();
}

$userId = $_SESSION['user_id'];

// Prevent duplicates
$chk = $conn->prepare("SELECT id FROM reviews WHERE book_id=? AND user_id=?");
$chk->bind_param("ii", $bookId, $userId);
$chk->execute();
if ($chk->get_result()->num_rows > 0) {
    header("Location: view_book.php?id=$bookId");
    exit();
}

$ins = $conn->prepare("
    INSERT INTO reviews (book_id, user_id, rating, review)
    VALUES (?, ?, ?, ?)
");
$ins->bind_param("iiis", $bookId, $userId, $rating, $review);
$ins->execute();

header("Location: view_book.php?id=$bookId");
