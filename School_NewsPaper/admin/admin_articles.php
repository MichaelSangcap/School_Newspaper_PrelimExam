<?php
// admin/admin_articles.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

require_once("../includes/db_connect.php");

$message = "";

// Handle deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $article_id = (int)$_GET['delete'];

    // Get the author id and title before deletion
    $stmt = $pdo->prepare("SELECT author_id, title FROM articles WHERE article_id = ?");
    $stmt->execute([$article_id]);
    $article = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($article) {
        $author_id = $article['author_id'];
        $title = $article['title'];

        // Delete article
        $del = $pdo->prepare("DELETE FROM articles WHERE article_id = ?");
        $del->execute([$article_id]);

        // Notify the author
        $notif_message = "Your article titled '" . $title . "' has been deleted by an admin.";
        $notify = $pdo->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
        $notify->execute([$author_id, $notif_message]);

        $message = "Article deleted and author notified successfully!";
    } else {
        $message = "Article not found.";
    }
}

// Fetch all articles with author names
$stmt = $pdo->query("SELECT a.article_id, a.title, a.created_at, u.username 
                     FROM articles a
                     JOIN users u ON a.author_id = u.user_id
                     ORDER BY a.created_at DESC");
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - Manage Articles</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include("../includes/header.php"); ?>

<div class="container">
    <h2>Manage Articles</h2>

    <?php if (!empty($message)) : ?>
        <p style="color:green;"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
        <?php foreach ($articles as $art): ?>
        <tr>
            <td><?php echo $art['article_id']; ?></td>
            <td><?php echo htmlspecialchars($art['title']); ?></td>
            <td><?php echo htmlspecialchars($art['username']); ?></td>
            <td><?php echo $art['created_at']; ?></td>
            <td>
                <a href="?delete=<?php echo $art['article_id']; ?>" 
                   onclick="return confirm('Are you sure you want to delete this article?')">
                   Delete
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php include("../includes/footer.php"); ?>
</body>
</html>
