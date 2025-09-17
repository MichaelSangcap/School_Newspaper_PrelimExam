<?php
// includes/functions.php
require_once("db_connect.php");

/**
 * Send a notification to a user
 */
function sendNotification($user_id, $message) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO notifications (user_id, message) VALUES (?,?)");
    $stmt->execute([$user_id, $message]);
}

/**
 * Get notifications for a user
 */
function getUserNotifications($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
