<?php
// admin/dashboard.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
require_once("../includes/db_connect.php");

// --- Get all categories for dropdown ---
$cats = $pdo->query("SELECT * FROM categories ORDER BY category_name ASC")->fetchAll(PDO::FETCH_ASSOC);

// --- Determine selected category ---
$selected_cat = isset($_GET['category_id']) && is_numeric($_GET['category_id']) ? (int)$_GET['category_id'] : 0;

// --- Build query ---
if ($selected_cat > 0) {
    $stmt = $pdo->prepare("SELECT a.article_id, a.title, a.created_at, u.username AS author, c.category_name 
                           FROM articles a
                           JOIN users u ON a.author_id = u.user_id
                           LEFT JOIN categories c ON a.category_id = c.category_id
                           WHERE a.category_id=?
                           ORDER BY a.created_at DESC");
    $stmt->execute([$selected_cat]);
} else {
    $stmt = $pdo->query("SELECT a.article_id, a.title, a.created_at, u.username AS author, c.category_name 
                         FROM articles a
                         JOIN users u ON a.author_id = u.user_id
                         LEFT JOIN categories c ON a.category_id = c.category_id
                         ORDER BY a.created_at DESC");
}
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include("../includes/header.php"); ?>
<div class="container">
    <h2>Admin Dashboard</h2>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>

    <h3>Quick Links</h3>
    <ul>
        <li><a href="categories.php">➕ Manage Categories</a></li>
        <li><a href="admin_articles.php">📝 Manage Articles</a></li>
        <li><a href="../index.php">🏠 Back to Homepage</a></li>
        <li><a href="../logout.php">🚪 Logout</a></li>
    </ul>

    <hr>
    <h3>View Articles by Category</h3>

    <!-- Category Filter Form -->
    <form method="GET">
        <label>Filter by Category:</label>
        <select name="category_id" onchange="this.form.submit()">
            <option value="0">All Categories</option>
            <?php foreach ($cats as $cat): ?>
                <option value="<?php echo $cat['category_id']; ?>" 
                    <?php if ($selected_cat==$cat['category_id']) echo "selected"; ?>>
                    <?php echo htmlspecialchars($cat['category_name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <noscript><button type="submit">Go</button></noscript>
    </form>

    <br>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Title</th>
            <th>Category</th>
            <th>Author</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
        <?php foreach ($articles as $art): ?>
        <tr>
            <td><?php echo htmlspecialchars($art['title']); ?></td>
            <td><?php echo htmlspecialchars($art['category_name']); ?></td>
            <td><?php echo htmlspecialchars($art['author']); ?></td>
            <td><?php echo $art['created_at']; ?></td>
            <td>
                <a href="admin_articles.php?delete=<?php echo $art['article_id']; ?>"
                   onclick="return confirm('Delete this article?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php include("../includes/footer.php"); ?>
</body>
</html>
