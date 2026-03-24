<?php
require_once("../config/db.php");
include("../includes/session.php");

if (isset($_GET['id'])) {
    $user_id = $_GET['id'];
    $conn->query("DELETE FROM users WHERE id = $user_id");
    header("Location: manage_users.php");
    exit();
}
?>
