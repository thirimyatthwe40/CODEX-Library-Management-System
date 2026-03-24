<?php
require_once("../config/db.php");
include("../includes/session.php");

if (isset($_GET['id'])) {
    $book_id = $_GET['id'];
    $conn->query("DELETE FROM books WHERE id = $book_id");
    header("Location: view_books.php");
    exit();
}
?>
