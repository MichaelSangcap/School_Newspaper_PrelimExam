<?php
// view_article.php
session_start();
require_once("includes/db_connect.php");

// Check article ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("No article ID specified.");
}
$article_id = (int)$_GET['id'];

// Fetch article with author info
$stmt = $pdo->prepare("SELECT a.*, u.username AS author, u.user_id AS author_id 
                       FROM articles a
                       JOIN users u ON a.author_id = u.user_id
                       WHERE a.article_id=?");
$stmt->execute([$article_id]);
$article = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$article) {
    die("Article not found.");
}

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
$message = "";

// Handle request edit access
if ($user_id && isset($_POST['request_edit']) && $_SESSION['role'] === 'writer') {
    // check if already requested
    $check = $pdo->prepare("SELECT * FROM edit_requests WHERE article_id=? AND requester_id=?");
    $check->execute([$article_id, $user_id]);

    if ($check->rowCount() === 0) {
        $pdo->prepare("INSERT INTO edit_requests (article_id, requester_id, status) VALUES (?,?, 'pending')")
            ->execute([$article_id, $user_id]);

        // notify the article author
        $notif_msg = "A writer requested edit access to your article '" . $article['title'] . "'.";
        $pdo->prepare("INSERT INTO notifications (user_id, message) VALUES (?,?)")
            ->execute([$article['author_id'], $notif_msg]);

        $message = "Edit request sent to the author!";
    } else {
        $message = "You already requested edit access for this article.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($article['title']); ?></title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include("includes/header.php"); ?>
<div class="container">
    <h2><?php echo htmlspecialchars($article['title']); ?></h2>
    <p><strong>Author:</strong> <?php echo htmlspecialchars($article['author']); ?> | <strong>Date:</strong> <?php echo $article['created_at']; ?></p>

    <?php if (!empty($article['image_path'])): ?>
        <img src="<?php echo $article['image_path']; ?>" width="400" style="display:block;margin-bottom:15px;">
    <?php endif; ?>

    <p><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>

    <?php if (!empty($message)): ?>
        <p style="color:green;"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'writer' && $article['author_id'] != $_SESSION['user_id']): ?>
        <form method="POST">
            <button type="submit" name="request_edit">Request Edit Access</button>
        </form>
    <?php endif; ?>

    <p><a href="index.php">&laquo; Back to Homepage</a></p>
</div>
<?php include("includes/footer.php"); ?>
</body>
</html>
