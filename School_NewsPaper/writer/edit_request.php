<?php
// writer/edit_request.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'writer') {
    header("Location: ../login.php");
    exit();
}

require_once("../includes/db_connect.php");

$user_id = $_SESSION['user_id'];
$message = "";

// Handle edit request submission
if (isset($_GET['request']) && is_numeric($_GET['request'])) {
    $article_id = (int)$_GET['request'];

    // Check if request already exists
    $check = $pdo->prepare("SELECT * FROM edit_requests WHERE article_id=? AND requester_id=?");
    $check->execute([$article_id, $user_id]);
    if ($check->rowCount() == 0) {
        $stmt = $pdo->prepare("INSERT INTO edit_requests (article_id, requester_id, status) VALUES (?,?, 'pending')");
        $stmt->execute([$article_id, $user_id]);

        // Notify article author
        $author_stmt = $pdo->prepare("SELECT author_id, title FROM articles WHERE article_id=?");
        $author_stmt->execute([$article_id]);
        $article = $author_stmt->fetch(PDO::FETCH_ASSOC);
        if ($article) {
            $author_id = $article['author_id'];
            $title = $article['title'];
            $notif_msg = "A writer requested edit access to your article '" . $title . "'. Please review it.";
            $notify = $pdo->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
            $notify->execute([$author_id, $notif_msg]);
        }

        $message = "Edit request sent!";
    } else {
        $message = "You already requested edit access for this article.";
    }
}

// Fetch all articles not authored by the current writer
$stmt = $pdo->prepare("SELECT a.article_id, a.title, u.username 
                       FROM articles a
                       JOIN users u ON a.author_id = u.user_id
                       WHERE a.author_id != ?
                       ORDER BY a.created_at DESC");
$stmt->execute([$user_id]);
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Request Edit Access</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include("../includes/header.php"); ?>

<div class="container">
    <h2>Request Edit Access to Articles</h2>
    <?php if (!empty($message)) : ?>
        <p style="color:green;"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Title</th>
            <th>Author</th>
            <th>Action</th>
        </tr>
        <?php foreach ($articles as $art): ?>
        <tr>
            <td><?php echo htmlspecialchars($art['title']); ?></td>
            <td><?php echo htmlspecialchars($art['username']); ?></td>
            <td>
                <a href="?request=<?php echo $art['article_id']; ?>" 
                   onclick="return confirm('Send edit request for this article?')">Request Edit</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php include("../includes/footer.php"); ?>
</body>
</html>
