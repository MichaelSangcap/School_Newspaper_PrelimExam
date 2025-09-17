<?php
// writer/manage_edit_requests.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'writer') {
    header("Location: ../login.php");
    exit();
}
require_once("../includes/db_connect.php");

$user_id = $_SESSION['user_id'];
$message = "";

// Handle accept/reject
if (isset($_GET['action'], $_GET['req']) && is_numeric($_GET['req'])) {
    $req_id = (int)$_GET['req'];
    $action = $_GET['action'] === 'accept' ? 'accepted' : 'rejected';

    // Find the request and article author
    $req_stmt = $pdo->prepare("SELECT er.*, a.title, a.author_id, er.requester_id FROM edit_requests er
                               JOIN articles a ON er.article_id = a.article_id
                               WHERE er.request_id = ? AND a.author_id = ?");
    $req_stmt->execute([$req_id, $user_id]);
    $req = $req_stmt->fetch(PDO::FETCH_ASSOC);

    if ($req) {
        $update = $pdo->prepare("UPDATE edit_requests SET status=? WHERE request_id=?");
        $update->execute([$action, $req_id]);

        // Notify the requester
        $notif_msg = "Your edit request for the article '" . $req['title'] . "' was " . $action . ".";
        $notify = $pdo->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
        $notify->execute([$req['requester_id'], $notif_msg]);

        $message = "Request " . $action . "!";
    } else {
        $message = "Request not found or not yours to manage.";
    }
}

// Fetch all edit requests for articles authored by this writer
$stmt = $pdo->prepare("SELECT er.request_id, er.status, u.username AS requester, a.title
                       FROM edit_requests er
                       JOIN articles a ON er.article_id = a.article_id
                       JOIN users u ON er.requester_id = u.user_id
                       WHERE a.author_id = ?
                       ORDER BY er.created_at DESC");
$stmt->execute([$user_id]);
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Edit Requests</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include("../includes/header.php"); ?>
<div class="container">
    <h2>Manage Edit Requests</h2>
    <?php if (!empty($message)) : ?>
        <p style="color:green;"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Article</th>
            <th>Requester</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php foreach ($requests as $r): ?>
        <tr>
            <td><?php echo htmlspecialchars($r['title']); ?></td>
            <td><?php echo htmlspecialchars($r['requester']); ?></td>
            <td><?php echo htmlspecialchars($r['status']); ?></td>
            <td>
                <?php if ($r['status'] === 'pending'): ?>
                    <a href="?action=accept&req=<?php echo $r['request_id']; ?>">Accept</a> | 
                    <a href="?action=reject&req=<?php echo $r['request_id']; ?>">Reject</a>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php include("../includes/footer.php"); ?>
</body>
</html>
