<?php
$host = "localhost";
$user = "root";
$pass = ""; // Change this if your MySQL has a password
$dbname = "codex_library";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
