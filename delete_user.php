<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - Codex</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');

/* 🔒 GLOBAL FIX */
*,
*::before,
*::after {
    box-sizing: border-box;
}

html, body {
    margin: 0;
    padding: 0;
    width: 100%;
    overflow-x: hidden; /* ✅ NO HORIZONTAL SCROLL */
    font-family: 'Poppins', sans-serif;
    background: #FAF9FF;
}

/* NAVBAR */
.navbar {
    width: 100%;
    padding: 15px 40px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #FFF;
    border-bottom: 2px solid #E6E4F2;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.navbar .logo {
    font-size: 28px;
    font-weight: 700;
    color: #6B4EFF;
    text-decoration: none;
}

.navbar .links {
    display: flex;
    gap: 20px;
    flex-wrap: wrap; /* ✅ prevents overflow */
}

.navbar .links a {
    text-decoration: none;
    font-size: 16px;
    font-weight: 600;
    color: #5A4BB7;
    padding: 8px 16px;
    border-radius: 50px;
    background: #F2F0FF;
    transition: 0.3s ease;
}

.navbar .links a:hover {
    background: #E4DEFF;
    color: #3428A7;
}

.navbar .logout-btn {
    background: #FF6074;
    color: white;
    padding: 8px 18px;
    font-size: 16px;
    border-radius: 50px;
    border: none;
    font-weight: 600;
    cursor: pointer;
}

.navbar .logout-btn:hover {
    background: #E04C60;
}

/* MAIN CONTENT */
.main-content {
    width: 100%;
    max-width: 1200px;
    margin: 30px auto;
    padding: 0 20px;
}

.welcome-text {
    font-size: 24px;
    font-weight: 600;
    color: #4C4071;
    margin-bottom: 10px;
}

.subtitle-text {
    font-size: 16px;
    color: #837DB5;
    margin-bottom: 30px;
}

/* DASHBOARD CARDS */
.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 24px;
}

.card {
    background: #FFF;
    border-radius: 16px;
    padding: 26px;
    text-align: center;
    box-shadow: 0 4px 12px rgba(107,76,255,0.10);
    border: 1px solid #EDEBFA;
    transition: 0.3s ease;
}

.card:hover {
    transform: translateY(-5px) scale(1.03);
    box-shadow: 0 6px 18px rgba(107,76,255,0.18);
}

.card i {
    font-size: 36px;
    color: #6B4EFF;
    margin-bottom: 12px;
}

.card a {
    display: block;
    margin-top: 10px;
    font-size: 16px;
    font-weight: 600;
    text-decoration: none;
    color: #4B3EB1;
}

.card a:hover {
    color: #3428A7;
}

/* FOOTER */
footer {
    text-align: center;
    padding: 14px 0;
    background: #F2F0FF;
    color: #6B4EFF;
    font-size: 14px;
    font-weight: 500;
}

/* MOBILE */
@media (max-width: 768px) {
    .navbar {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <a href="dashboard.php" class="logo">Codex Admin</a>

    <div class="links">
        <a href="add_book.php"><i class="fas fa-plus-circle"></i> Add Book</a>
        <a href="view_books.php"><i class="fas fa-book-open"></i> View Books</a>
        <a href="manage_users.php"><i class="fas fa-users"></i> Manage Users</a>
        <a href="view_reviews.php"><i class="fas fa-comments"></i> Reviews</a>
    </div>

    <form action="../auth/logout.php" method="post">
        <button class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</button>
    </form>
</div>

<!-- MAIN -->
<div class="main-content">
    <div class="welcome-text">
        👋 Hello, <?= htmlspecialchars($_SESSION['user_name']) ?>!
    </div>
    <div class="subtitle-text">
        What would you like to do today?
    </div>

    <div class="cards">
        <div class="card">
            <i class="fas fa-plus-circle"></i>
            <a href="add_book.php">Add New Book</a>
        </div>

        <div class="card">
            <i class="fas fa-book-open"></i>
            <a href="view_books.php">View All Books</a>
        </div>

        <div class="card">
            <i class="fas fa-users-cog"></i>
            <a href="manage_users.php">Manage Users</a>
        </div>

        <div class="card">
            <i class="fas fa-comments"></i>
            <a href="view_reviews.php">View Reviews</a>
        </div>
    </div>
</div>

<footer>
    © <?= date("Y") ?> Codex Admin
</footer>

</body>
</html>
