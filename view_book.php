<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

require_once("../config/db.php");

$bookId = (int)($_GET['id'] ?? 0);
if (!$bookId) {
    header("Location: view_books.php");
    exit();
}

/* FETCH BOOK */
$stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
$stmt->bind_param("i", $bookId);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();
if (!$book) die("Book not found.");

/* FETCH ALL CATEGORIES */
$catResult = $conn->query("SELECT id, name FROM categories ORDER BY name");
$allCategories = $catResult->fetch_all(MYSQLI_ASSOC);

/* FETCH BOOK CATEGORIES */
$selStmt = $conn->prepare("SELECT category_id FROM book_categories WHERE book_id = ?");
$selStmt->bind_param("i", $bookId);
$selStmt->execute();
$res = $selStmt->get_result();
$bookCats = [];
while ($row = $res->fetch_assoc()) {
    $bookCats[] = $row['category_id'];
}

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"]);
    $author = trim($_POST["author"]);
    $description = trim($_POST["description"]);
    $selectedCategories = $_POST["category"] ?? [];
    $imageFile = $_FILES['cover_image'] ?? null;

    if (!$title || !$author || !$description) {
        $error = "⚠️ Please fill in all fields.";
    } elseif (count($selectedCategories) < 1 || count($selectedCategories) > 5) {
        $error = "⚠️ Select between 1 and 5 categories.";
    } else {
        /* UPDATE BOOK */
        $updateStmt = $conn->prepare(
            "UPDATE books SET title = ?, author = ?, description = ? WHERE id = ?"
        );
        $updateStmt->bind_param("sssi", $title, $author, $description, $bookId);
        $updateStmt->execute();

        /* UPDATE COVER IMAGE (TITLE WITH SPACES SUPPORTED) */
        if ($imageFile && $imageFile['error'] === 0) {
            $targetDir = "../assets/images/books/";
            if (!file_exists($targetDir)) mkdir($targetDir, 0755, true);

            $fileName = $title . ".jpg"; // KEEP SPACES
            move_uploaded_file($imageFile['tmp_name'], $targetDir . $fileName);
        }

        /* UPDATE CATEGORIES */
        $conn->query("DELETE FROM book_categories WHERE book_id = $bookId");
        $catInsert = $conn->prepare(
            "INSERT INTO book_categories (book_id, category_id) VALUES (?, ?)"
        );
        foreach ($selectedCategories as $cid) {
            $catInsert->bind_param("ii", $bookId, $cid);
            $catInsert->execute();
        }

        $success = "📚 Book updated successfully!";
        $bookCats = $selectedCategories;
        $book['title'] = $title;
        $book['author'] = $author;
        $book['description'] = $description;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Book – Codex Admin</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
html, body {
    margin: 0;
    padding: 0;
    width: 100%;
    overflow-x: hidden; /* 🔒 NO HORIZONTAL SCROLL */
    font-family: 'Poppins', sans-serif;
    background: #FAF9FF;
    box-sizing: border-box;
}
*, *::before, *::after { box-sizing: border-box; }

.navbar {
    width: 100%;
    padding: 16px 36px;
    background: #fff;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 2px solid #E6E4F2;
}

.logo {
    font-size: 28px;
    font-weight: 700;
    color: #6B4EFF;
    text-decoration: none;
}

.links {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
}

.links a {
    background: #F2F0FF;
    padding: 8px 14px;
    border-radius: 50px;
    color: #5A4BB7;
    font-weight: 600;
    text-decoration: none;
}

.logout-btn {
    background: #FF6074;
    color: white;
    padding: 8px 18px;
    border-radius: 50px;
    border: none;
    cursor: pointer;
}

.main-content {
    max-width: 900px;
    margin: 30px auto;
    padding: 0 20px;
}

.form-wrapper {
    background: white;
    padding: 30px;
    border-radius: 14px;
    box-shadow: 0 4px 14px rgba(107,76,255,0.1);
}

input, textarea {
    width: 100%;
    padding: 12px;
    margin-bottom: 16px;
    border-radius: 8px;
    border: 1px solid #ccc;
}

.category-box {
    background: #F2F0FF;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 16px;
}

.checkbox-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}

.current-cover {
    width: 160px;
    border-radius: 10px;
    margin-bottom: 16px;
}

button {
    width: 100%;
    background: #6B4EFF;
    color: white;
    padding: 14px;
    border-radius: 8px;
    border: none;
    font-size: 18px;
    cursor: pointer;
}

.success { color: green; text-align: center; }
.error { color: red; text-align: center; }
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
        <button class="logout-btn">Logout</button>
    </form>
</div>

<div class="main-content">
    <div class="form-wrapper">

        <?php
        $imgFile = "../assets/images/books/" . $book['title'] . ".jpg";
        $imgSrc = file_exists($imgFile)
            ? "../assets/images/books/" . rawurlencode($book['title']) . ".jpg"
            : "../assets/images/no-cover.png";
        ?>
        <img src="<?= $imgSrc ?>" class="current-cover">

        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="title" value="<?= htmlspecialchars($book['title']) ?>" required>
            <input type="text" name="author" value="<?= htmlspecialchars($book['author']) ?>" required>

            <div class="category-box">
                <strong>Categories (1–5)</strong>
                <div class="checkbox-grid">
                    <?php foreach ($allCategories as $cat): ?>
                        <label>
                            <input type="checkbox" name="category[]" value="<?= $cat['id'] ?>"
                                <?= in_array($cat['id'], $bookCats) ? 'checked' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <textarea name="description" rows="4" required><?= htmlspecialchars($book['description']) ?></textarea>

            <input type="file" name="cover_image" accept="image/jpeg">

            <button type="submit">Save Changes</button>

            <?php if ($success): ?><div class="success"><?= $success ?></div><?php endif; ?>
            <?php if ($error): ?><div class="error"><?= $error ?></div><?php endif; ?>
        </form>
    </div>
</div>

</body>
</html>
