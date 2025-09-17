<?php
// writer/home.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'writer') {
    header("Location: ../login.php");
    exit();
}
require_once("../includes/db_connect.php");

$user_id = $_SESSION['user_id'];
$message = "";

// Optional: handle article deletion by the writer
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    // delete only if owned by this writer
    $pdo->prepare("DELETE FROM articles WHERE article_id=? AND author_id=?")->execute([$del_id,$user_id]);
    $message = "Article deleted successfully.";
}

// Fetch articles authored by this writer
$stmt = $pdo->prepare("SELECT a.*, c.category_name FROM articles a 
                       LEFT JOIN categories c ON a.category_id=c.category_id
                       WHERE author_id=? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Writer Homepage</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="css/writer_style.css">
</head>
<body>
<?php include("../includes/header.php"); ?>
<div class="container">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
    <p>This is your writer homepage. Manage your articles and access all features below.</p>

    <!-- Back to Homepage Button -->
    <p><a href="../index.php" style="background:#28a745;color:black;padding:8px 12px;text-decoration:none;border-radius:4px;">⬅ Back to Homepage</a></p>

    <?php if (!empty($message)): ?>
        <p style="color:green;"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <h3>Quick Links</h3>
    <ul>
        <li><a href="post_article.php">➕ Post New Article</a></li>
        <li><a href="edit_request.php">✉️ Request Edit Access</a></li>
        <li><a href="shared_articles.php">📚 View Shared Articles</a></li>
        <li><a href="manage_edit_requests.php">📝 Manage Edit Requests</a></li>
        <li><a href="notifications.php">🔔 Notifications</a></li>
    </ul>

    <h3>Your Articles</h3>
    <?php if (count($articles) > 0): ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Category</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
            <?php foreach ($articles as $art): ?>
            <tr>
                <td>
                    <?php if (!empty($art['image_path'])): ?>
                        <img src="../<?php echo $art['image_path']; ?>" width="80">
                    <?php else: ?>
                        No image
                    <?php endif; ?>
                </td>
                <td>
                    <a href="../view_article.php?id=<?php echo $art['article_id']; ?>">
                        <?php echo htmlspecialchars($art['title']); ?>
                    </a>
                </td>
                <td><?php echo htmlspecialchars($art['category_name']); ?></td>
                <td><?php echo $art['created_at']; ?></td>
                <td>
                    <a href="edit_article.php?id=<?php echo $art['article_id']; ?>">Edit</a>
                    | 
                    <a href="?delete=<?php echo $art['article_id']; ?>"
                       onclick="return confirm('Are you sure you want to delete this article?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>You haven’t posted any articles yet. <a href="post_article.php">Post one now</a>.</p>
    <?php endif; ?>
</div>
<?php include("../includes/footer.php"); ?>
</body>
</html>
