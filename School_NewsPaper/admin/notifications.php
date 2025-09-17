<?php
// admin/notifications.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
require_once("../includes/db_connect.php");

$stmt = $pdo->query("SELECT n.*, u.username FROM notifications n
                     JOIN users u ON n.user_id = u.user_id
                     ORDER BY n.created_at DESC");
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Notifications</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="css/admin_style.css">
</head>
<body>
<?php include("../includes/header.php"); ?>
<div class="container">
    <h2>All Notifications</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>User</th>
            <th>Message</th>
            <th>Date</th>
        </tr>
        <?php foreach ($notifications as $n): ?>
        <tr>
            <td><?php echo htmlspecialchars($n['username']); ?></td>
            <td><?php echo htmlspecialchars($n['message']); ?></td>
            <td><?php echo $n['created_at']; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php include("../includes/footer.php"); ?>
</body>
</html>
