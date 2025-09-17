<?php
// writer/shared_articles.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'writer') {
    header("Location: ../login.php");
    exit();
}
require_once("../includes/db_connect.php");

$user_id = $_SESSION['user_id'];

// Fetch articles where edit request accepted
$stmt = $pdo->prepare("SELECT a.article_id, a.title, a.content, a.image_path, u.username AS author
                       FROM edit_requests er
                       JOIN articles a ON er.article_id = a.article_id
                       JOIN users u ON a.author_id = u.user_id
                       WHERE er.requester_id = ? AND er.status='accepted'
                       ORDER BY a.created_at DESC");
$stmt->execute([$user_id]);
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shared Articles</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include("../includes/header.php"); ?>
<div class="container">
    <h2>Articles You Can Edit</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Title</th>
            <th>Author</th>
            <th>Image</th>
            <th>Content</th>
            <th>Edit</th>
        </tr>
        <?php foreach ($articles as $art): ?>
        <tr>
            <td><?php echo htmlspecialchars($art['title']); ?></td>
            <td><?php echo htmlspecialchars($art['author']); ?></td>
            <td>
                <?php if ($art['image_path']): ?>
                    <img src="../<?php echo $art['image_path']; ?>" width="100">
                <?php endif; ?>
            </td>
            <td><?php echo htmlspecialchars(substr($art['content'],0,100)); ?>...</td>
            <td><a href="edit_article.php?id=<?php echo $art['article_id']; ?>">Edit</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php include("../includes/footer.php"); ?>
</body>
</html>
