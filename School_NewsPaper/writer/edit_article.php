<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'writer') {
    header("Location: ../login.php");
    exit();
}
require_once("../includes/db_connect.php");

$user_id = $_SESSION['user_id'];
$message = "";

// Validate article ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("No article ID specified.");
}
$article_id = (int)$_GET['id'];

// Fetch article
$stmt = $pdo->prepare("SELECT * FROM articles WHERE article_id=? AND author_id=?");
$stmt->execute([$article_id, $user_id]);
$article = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$article) {
    die("Article not found or you don’t have permission to edit it.");
}

// Fetch categories
$cats = $pdo->query("SELECT * FROM categories ORDER BY category_name ASC")->fetchAll(PDO::FETCH_ASSOC);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $category_id = $_POST['category_id'];
    $image_path = $article['image_path'];

    // Handle optional image upload
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = "../assets/images/uploads/";
        $uploadFile = $uploadDir . basename($_FILES['image']['name']);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
            $image_path = "assets/images/uploads/" . basename($_FILES['image']['name']);
        }
    }

    // Update DB
    $upd = $pdo->prepare("UPDATE articles SET title=?, content=?, image_path=?, category_id=? WHERE article_id=? AND author_id=?");
    $upd->execute([$title, $content, $image_path, $category_id, $article_id, $user_id]);

    $message = "Article updated successfully!";
    // Refresh article
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE article_id=? AND author_id=?");
    $stmt->execute([$article_id, $user_id]);
    $article = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Article</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include("../includes/header.php"); ?>
<div class="container">
    <h2>Edit Article</h2>

    <?php if (!empty($message)): ?>
        <p style="color:green;"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label>Title:</label><br>
        <input type="text" name="title" value="<?php echo htmlspecialchars($article['title']); ?>" required><br><br>

        <label>Category:</label><br>
        <select name="category_id" required>
            <option value="">-- Select Category --</option>
            <?php foreach ($cats as $cat): ?>
                <option value="<?php echo $cat['category_id']; ?>"
                    <?php if ($cat['category_id']==$article['category_id']) echo "selected"; ?>>
                    <?php echo htmlspecialchars($cat['category_name']); ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Content:</label><br>
        <textarea name="content" rows="10" cols="70" required><?php echo htmlspecialchars($article['content']); ?></textarea><br><br>

        <?php if (!empty($article['image_path'])): ?>
            <p>Current Image:</p>
            <img src="../<?php echo $article['image_path']; ?>" width="150"><br>
        <?php endif; ?>

        <label>Upload New Image (optional):</label><br>
        <input type="file" name="image"><br><br>

        <button type="submit">Update Article</button>
    </form>

    <p><a href="home.php">&laquo; Back to Writer Home</a></p>
</div>
<?php include("../includes/footer.php"); ?>
</body>
</html>
