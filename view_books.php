<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

require_once("../config/db.php");

$users = $conn->query("SELECT * FROM users WHERE role = 'member'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users – Codex Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');

        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background: #FAF9FF;
            overflow-x: hidden;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* TOP NAV */
        .navbar {
            width: 100%;
            background: #FFF;
            padding: 14px 36px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid #E6E4F2;
            box-shadow: 0 1px 4px rgba(0,0,0,0.05);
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
        }

        .navbar .links a {
            text-decoration: none;
            font-size: 16px;
            font-weight: 600;
            color: #5A4BB7;
            padding: 8px 14px;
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
            transition: 0.3s ease;
        }

        .navbar .logout-btn:hover {
            background: #E04C60;
        }

        /* MAIN CONTENT */
        .main-content {
            flex: 1;
            width: 100%;
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .section-title {
            font-size: 28px;
            font-weight: 700;
            color: #4C4071;
            margin-bottom: 20px;
        }

        .users-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 12px;
        }

        .users-table th {
            background: #6B4EFF;
            color: white;
            text-align: left;
            padding: 12px 16px;
            font-size: 16px;
            font-weight: 600;
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
        }

        .users-table td {
            background: white;
            padding: 14px 16px;
            border-top: 0;
            font-size: 15px;
            color: #333;
        }

        .users-table tr {
            box-shadow: 0 2px 8px rgba(107,76,255,0.05);
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            text-decoration: none;
            display: inline-block;
            padding: 8px 14px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 50px;
            background: #6B4EFF;
            color: white;
            transition: 0.25s ease;
        }

        .btn:hover {
            background: #5340C1;
        }

        .btn-danger {
            background: #FF6074;
        }

        .btn-danger:hover {
            background: #E04C60;
        }

        footer {
            text-align: center;
            padding: 14px 0;
            background: #F2F0FF;
            color: #6B4EFF;
            font-size: 14px;
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .users-table thead {
                display: none;
            }

            .users-table, .users-table tbody, .users-table tr, .users-table td {
                display: block;
                width: 100%;
            }

            .users-table tr {
                margin-bottom: 15px;
                box-shadow: none;
                border: 1px solid #ccc;
                border-radius: 8px;
                background: white;
                padding: 12px;
            }

            .users-table td {
                padding: 10px 0;
                position: relative;
            }

            .users-table td::before {
                content: attr(data-label);
                font-weight: 700;
                color: #6B4EFF;
                display: block;
                margin-bottom: 6px;
            }
        }
    </style>
</head>
<body>

<!-- TOP NAV -->
<div class="navbar">
    <a href="dashboard.php" class="logo">Codex Admin</a>

    <div class="links">
        <a href="add_book.php"><i class="fas fa-plus-circle"></i> Add Book</a>
        <a href="view_books.php"><i class="fas fa-book-open"></i> View Books</a>
        <a href="manage_users.php"><i class="fas fa-users"></i> Manage Users</a>
        <a href="view_reviews.php"><i class="fas fa-comments"></i> All Reviews</a>
    </div>

    <form action="../auth/logout.php" method="post" style="margin:0;">
        <button class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</button>
    </form>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    <div class="section-title"><i class="fas fa-users"></i> Manage Users</div>

    <table class="users-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $users->fetch_assoc()): ?>
                <tr>
                    <td data-label="Name"><?= htmlspecialchars($row["name"]) ?></td>
                    <td data-label="Email"><?= htmlspecialchars($row["email"]) ?></td>
                    <td data-label="Action">
                        <div class="actions">
                            <a class="btn" href="view_user.php?id=<?= $row["id"] ?>">
                                <i class="fas fa-eye"></i> View
                            </a>
                            <a class="btn btn-danger"
                               href="delete_user.php?id=<?= $row["id"] ?>"
                               onclick="return confirm('Delete this user?');">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                        </div>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<footer>
    © <?= date("Y") ?> Codex Admin
</footer>

</body>
</html>
