<?php
session_start();
require_once("includes/db_connect.php");

// Fetch all articles with author info
$stmt = $pdo->query("SELECT a.article_id, a.title, a.content, a.image_path, a.created_at, u.username AS author 
                     FROM articles a
                     JOIN users u ON a.author_id = u.user_id
                     ORDER BY a.created_at DESC");
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);

// If logged-in writer, fetch their own articles separately
$writer_articles = [];
if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'writer') {
    $wstmt = $pdo->prepare("SELECT * FROM articles WHERE author_id=? ORDER BY created_at DESC");
    $wstmt->execute([$_SESSION['user_id']]);
    $writer_articles = $wstmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>School Newspaper System</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include("includes/header.php"); ?>
<div class="container">
    <h2>Welcome to the School Newspaper System</h2>

    <?php if (!isset($_SESSION['user_id'])): ?>
        <p><a href="login.php">Login</a> | <a href="register.php">Register</a></p>
    <?php else: ?>
        <p>Hello <?php echo htmlspecialchars($_SESSION['username']); ?>! (<a href="logout.php">Logout</a>)</p>
        <?php if ($_SESSION['role'] === 'writer'): ?>
            <p><a href="writer/home.php">Go to Writer Homepage</a></p>
        <?php elseif ($_SESSION['role'] === 'admin'): ?>
            <p><a href="admin/dashboard.php">Go to Admin Dashboard</a></p>
        <?php endif; ?>
    <?php endif; ?>

    <hr>

    <!-- Writer's own articles section -->
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'writer'): ?>
        <h3>Your Articles</h3>
        <?php if (count($writer_articles) > 0): ?>
            <table border="1" cellpadding="8" cellspacing="0">
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($writer_articles as $art): ?>
                <tr>
                    <td>
                        <?php if (!empty($art['image_path'])): ?>
                            <img src="<?php echo $art['image_path']; ?>" width="80">
                        <?php else: ?>
                            No image
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="view_article.php?id=<?php echo $art['article_id']; ?>">
                            <?php echo htmlspecialchars($art['title']); ?>
                        </a>
                    </td>
                    <td><?php echo $art['created_at']; ?></td>
                    <td><a href="writer/edit_article.php?id=<?php echo $art['article_id']; ?>">Edit</a></td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>You haven’t posted any articles yet. <a href="writer/post_article.php">Post one now</a>.</p>
        <?php endif; ?>
        <hr>
    <?php endif; ?>

    <!-- All articles section -->
    <h3>All Articles</h3>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Image</th>
            <th>Title</th>
            <th>Author</th>
            <th>Date</th>
            <th>Excerpt</th>
        </tr>
        <?php foreach ($articles as $art): ?>
        <tr>
            <td>
                <?php if (!empty($art['image_path'])): ?>
                    <img src="<?php echo $art['image_path']; ?>" width="80">
                <?php else: ?>
                    No image
                <?php endif; ?>
            </td>
            <td>
                <a href="view_article.php?id=<?php echo $art['article_id']; ?>">
                    <?php echo htmlspecialchars($art['title']); ?>
                </a>
            </td>
            <td><?php echo htmlspecialchars($art['author']); ?></td>
            <td><?php echo $art['created_at']; ?></td>
            <td><?php echo htmlspecialchars(substr($art['content'],0,80)); ?>...</td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php include("includes/footer.php"); ?>
</body>
</html>
