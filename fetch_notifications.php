<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch latest 10 notifications for this user or global notifications
$stmt = $pdo->prepare("
    SELECT id, title, message, is_read, created_at 
    FROM notifications 
    WHERE user_id = ? OR user_id IS NULL 
    ORDER BY created_at DESC 
    LIMIT 10
");
$stmt->execute([$user_id]);
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Count unread notifications
$stmt2 = $pdo->prepare("
    SELECT COUNT(*) as unread_count 
    FROM notifications 
    WHERE (user_id = ? OR user_id IS NULL) AND is_read = 0
");
$stmt2->execute([$user_id]);
$unread = $stmt2->fetch(PDO::FETCH_ASSOC)['unread_count'];

echo json_encode([
    'unread_count' => $unread,
    'notifications' => $notifications
]);