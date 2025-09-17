<?php
// writer/notifications.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'writer') {
    header("Location: ../login.php");
    exit();
}
require_once("../includes/db_connect.php");

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Notifications</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include("../includes/header.php"); ?>
<div class="container">
    <h2>Your Notifications</h2>
    <ul>
    <?php foreach ($notifications as $n): ?>
        <li><?php echo htmlspecialchars($n['message']); ?> (<?php echo $n['created_at']; ?>)</li>
    <?php endforeach; ?>
    </ul>
</div>
<?php include("../includes/footer.php"); ?>
</body>
</html>
