<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'writer') {
    header("Location: ../login.php");
    exit();
}
require_once("../includes/db_connect.php");

$user_id = $_SESSION['user_id'];
$message = "";

// Fetch categories for dropdown
$cats = $pdo->query("SELECT * FROM categories ORDER BY category_name ASC")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $category_id = $_POST['category_id'];
    $image_path = "";

    // Handle image upload
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = "../assets/images/uploads/";
        $uploadFile = $uploadDir . basename($_FILES['image']['name']);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
            $image_path = "assets/images/uploads/" . basename($_FILES['image']['name']);
        }
    }

    // Insert into DB
    $stmt = $pdo->prepare("INSERT INTO articles (author_id, title, content, image_path, category_id) VALUES (?,?,?,?,?)");
    $stmt->execute([$user_id, $title, $content, $image_path, $category_id]);

    $message = "Article posted successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Post New Article</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include("../includes/header.php"); ?>
<div class="container">
    <h2>Post New Article</h2>

    <?php if (!empty($message)): ?>
        <p style="color:green;"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label>Title:</label><br>
        <input type="text" name="title" required><br><br>

        <label>Category:</label><br>
        <select name="category_id" required>
            <option value="">-- Select Category --</option>
            <?php foreach ($cats as $cat): ?>
                <option value="<?php echo $cat['category_id']; ?>"><?php echo htmlspecialchars($cat['category_name']); ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Content:</label><br>
        <textarea name="content" rows="10" cols="70" required></textarea><br><br>

        <label>Image:</label><br>
        <input type="file" name="image"><br><br>

        <button type="submit">Post Article</button>
    </form>

    <p><a href="home.php">&laquo; Back to Writer Home</a></p>
</div>
<?php include("../includes/footer.php"); ?>
</body>
</html>
