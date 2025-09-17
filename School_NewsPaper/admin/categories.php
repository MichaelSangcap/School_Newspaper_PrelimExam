<?php
// admin/categories.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
require_once("../includes/db_connect.php");

$message = "";

// Handle new category submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['category_name'])) {
    $category_name = trim($_POST['category_name']);
    if (!empty($category_name)) {
        $stmt = $pdo->prepare("INSERT INTO categories (category_name) VALUES (?)");
        $stmt->execute([$category_name]);
        $message = "Category added successfully!";
    }
}

// Handle delete category (optional)
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM categories WHERE category_id=?")->execute([$del_id]);
    $message = "Category deleted.";
}

// Fetch categories
$stmt = $pdo->query("SELECT * FROM categories ORDER BY category_name ASC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Categories</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include("../includes/header.php"); ?>
<div class="container">
    <h2>Manage Categories</h2>

    <?php if (!empty($message)): ?>
        <p style="color:green;"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Add New Category:</label><br>
        <input type="text" name="category_name" required>
        <button type="submit">Add</button>
    </form>

    <h3>Existing Categories</h3>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Category Name</th>
            <th>Action</th>
        </tr>
        <?php foreach ($categories as $cat): ?>
        <tr>
            <td><?php echo htmlspecialchars($cat['category_name']); ?></td>
            <td>
                <a href="?delete=<?php echo $cat['category_id']; ?>" 
                   onclick="return confirm('Delete this category?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <p><a href="dashboard.php">&laquo; Back to Dashboard</a></p>
</div>
<?php include("../includes/footer.php"); ?>
</body>
</html>
