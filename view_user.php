<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

require_once("../config/db.php");

// Validate ID
$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: view_books.php");
    exit();
}

// Fetch book
$stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();
if (!$book) {
    echo "Book not found.";
    exit();
}

// Fetch categories
$catStmt = $conn->prepare("
    SELECT c.name
    FROM categories c
    JOIN book_categories bc ON c.id = bc.category_id
    WHERE bc.book_id = ?
");
$catStmt->bind_param("i", $id);
$catStmt->execute();
$catResult = $catStmt->get_result();
$bookCategories = [];
while ($r = $catResult->fetch_assoc()) {
    $bookCategories[] = $r['name'];
}

// Fetch reviews
$reviewsStmt = $conn->prepare("
    SELECT r.id, r.rating, r.review, r.created_at, u.name AS user_name
    FROM reviews r
    JOIN users u ON r.user_id=u.id
    WHERE r.book_id = ?
    ORDER BY r.created_at DESC
");
$reviewsStmt->bind_param("i", $id);
$reviewsStmt->execute();
$reviews = $reviewsStmt->get_result();

// Average rating
$avgStmt = $conn->prepare("SELECT AVG(rating) AS avg_rating FROM reviews WHERE book_id = ?");
$avgStmt->bind_param("i", $id);
$avgStmt->execute();
$avgRow = $avgStmt->get_result()->fetch_assoc();
$averageRating = $avgRow['avg_rating'];

// Image logic (preserve original title with spaces)
$title = $book['title'];
$encoded = rawurlencode($title);
$fsPath = $_SERVER['DOCUMENT_ROOT'] . "/Codex_FinalProject/assets/images/books/$title.jpg";
$urlPath = "/Codex_FinalProject/assets/images/books/$encoded.jpg";
$cover = file_exists($fsPath) ? $urlPath : "/Codex_FinalProject/assets/images/no-cover.png";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Book – Codex Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            overflow-x: hidden;
            font-family: 'Poppins', sans-serif;
            background: #FAF9FF;
        }

        /* NAVBAR */
        .navbar {
            width: 100%;
            background: #FFF;
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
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
            gap: 18px;
            flex-wrap: wrap;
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
        .navbar .logout-btn {
            background: #FF6074;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
        }

        .navbar .links a:hover,
        .navbar .logout-btn:hover {
            opacity: 0.85;
        }

        /* MAIN */
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .book-header {
            display: flex;
            flex-wrap: wrap;
            gap: 24px;
            margin-bottom: 24px;
        }

        .book-cover {
            width: 260px;
            height: 340px;
            object-fit: cover;
            border-radius: 12px;
            background: #eee;
            flex-shrink: 0;
        }

        .book-details {
            flex: 1;
            min-width: 280px;
        }

        .book-details h2 {
            color: #4C4071;
            font-size: 30px;
            font-weight: 700;
            margin: 0 0 10px;
        }

        .book-author {
            font-size: 18px;
            color: #837DB5;
            margin-bottom: 10px;
        }

        .category-badge {
            display: inline-block;
            background: #E4DEFF;
            color: #4B3EB1;
            padding: 6px 12px;
            border-radius: 50px;
            font-size: 14px;
            margin-right: 6px;
            margin-bottom: 8px;
        }

        .rating-display {
            font-size: 18px;
            color: #6B4EFF;
            margin: 14px 0;
        }

        .book-description {
            background: white;
            padding: 14px;
            border-radius: 8px;
            border: 1px solid #EDEBFA;
            font-size: 16px;
            line-height: 1.5;
            margin: 18px 0;
        }

        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 14px;
        }

        .btn {
            text-decoration: none;
            padding: 10px 16px;
            font-weight: 600;
            border-radius: 50px;
            background: #6B4EFF;
            color: white;
            transition: 0.25s ease;
            font-size: 15px;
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

        .review-card {
            background: white;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .review-card .user {
            font-weight: 600;
            color: #40392b;
        }
        .review-card .when {
            color: #777;
            font-size: 13px;
            margin-bottom: 6px;
        }

        footer {
            text-align: center;
            padding: 14px 0;
            background: #F2F0FF;
            color: #6B4EFF;
            font-size: 14px;
            font-weight: 500;
            margin-top: 30px;
        }
    </style>
</head>

<body>

<div class="navbar">
    <a href="dashboard.php" class="logo">Codex Admin</a>
    <div class="links">
        <a href="add_book.php"><i class="fas fa-plus-circle"></i> Add Book</a>
        <a href="view_books.php"><i class="fas fa-book-open"></i> View Books</a>
        <a href="manage_users.php"><i class="fas fa-users"></i> Manage Users</a>
        <a href="view_reviews.php"><i class="fas fa-comments"></i> All Reviews</a>
    </div>
    <form action="../auth/logout.php" method="post">
        <button class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</button>
    </form>
</div>

<div class="container">

    <div class="book-header">

        <!-- COVER -->
        <img src="<?= htmlspecialchars($cover) ?>" class="book-cover" alt="Book Cover">

        <!-- DETAILS -->
        <div class="book-details">
            <h2><?= htmlspecialchars($book['title']) ?></h2>
            <div class="book-author">by <?= htmlspecialchars($book['author']) ?></div>

            <div>
                <?php foreach ($bookCategories as $c): ?>
                    <span class="category-badge"><?= htmlspecialchars($c) ?></span>
                <?php endforeach; ?>
            </div>

            <div class="rating-display">
                <strong>Average Rating:</strong>
                <?= $averageRating ? number_format($averageRating,1)." ★" : "No ratings yet" ?>
            </div>

            <div class="book-description">
                <?= nl2br(htmlspecialchars($book['description'])) ?>
            </div>

            <div class="action-buttons">
                <a href="edit_book.php?id=<?= $book['id'] ?>" class="btn"><i class="fas fa-edit"></i> Edit</a>
                <a href="delete_book.php?id=<?= $book['id'] ?>" class="btn btn-danger"
                   onclick="return confirm('Delete this book?');"><i class="fas fa-trash"></i> Delete</a>
                <a href="view_books.php" class="btn"><i class="fas fa-arrow-left"></i> Back</a>
            </div>
        </div>

    </div>

    <hr>

    <h3>Reviews for this Book</h3>

    <?php if ($reviews->num_rows == 0): ?>
        <p>No reviews yet.</p>
    <?php endif; ?>

    <?php while ($r = $reviews->fetch_assoc()): ?>
        <div class="review-card">
            <div class="user"><?= htmlspecialchars($r['user_name']) ?></div>
            <div class="when"><?= date("M d, Y", strtotime($r['created_at'])) ?></div>
            <div><?= $r['rating'] ?> ★</div>
            <p><?= nl2br(htmlspecialchars($r['review'])) ?></p>
            <a href="delete_review.php?id=<?= $r['id'] ?>" class="btn btn-danger"
               onclick="return confirm('Delete this review?');">Delete Review</a>
        </div>
    <?php endwhile; ?>

</div>

<footer>
    © <?= date("Y") ?> Codex Admin
</footer>

</body>
</html>
