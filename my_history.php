<?php
session_start();
require_once 'includes/db.php';

if ($_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$result = $conn->query("
    SELECT b.title, bb.borrow_date, bb.due_date, bb.returned
    FROM borrowed_books bb
    JOIN books b ON bb.book_id = b.id
    WHERE bb.user_id = $user_id
    ORDER BY bb.borrow_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Borrow History - Codex</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'includes/header.php'; ?>

<main>
    <h2>📚 Your Borrow History</h2>
    <table>
        <tr>
            <th>Title</th><th>Borrowed</th><th>Due</th><th>Status</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row["title"]) ?></td>
            <td><?= $row["borrow_date"] ?></td>
            <td><?= $row["due_date"] ?></td>
            <td><?= $row["returned"] ? "✅ Returned" : "📖 Ongoing" ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</main>

<?php include 'includes/footer.php'; ?>
</body>
</html>
