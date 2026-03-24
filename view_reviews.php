<?php
require_once("../config/db.php");
include("../includes/session.php");

if (isset($_GET['record_id'])) {
    $record_id = $_GET['record_id'];

    // Fetch borrow date
    $result = $conn->query("SELECT borrow_date, book_id FROM borrow_records WHERE id = $record_id");
    $row = $result->fetch_assoc();

    $borrow_date = new DateTime($row['borrow_date']);
    $return_date = new DateTime(); // today
    $interval = $borrow_date->diff($return_date);
    $days = $interval->days;
    $fine = 0;

    // Assume 7-day limit, $1/day after that
    if ($days > 7) {
        $fine = ($days - 7) * 1;
    }

    // Update return
    $stmt = $conn->prepare("UPDATE borrow_records SET returned = 1, return_date = CURDATE(), fine_amount = ? WHERE id = ?");
    $stmt->bind_param("di", $fine, $record_id);
    $stmt->execute();

    // Make book available again
    $book_id = $row['book_id'];
    $conn->query("UPDATE books SET available = 1 WHERE id = $book_id");

    header("Location: borrow_return.php");
    exit();
}
?>
