<?php
session_start();
require_once "config/db.php"; // $pdo

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];
$action  = $_REQUEST['action'] ?? '';

// SEND message
if ($action === 'send' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $group_id = intval($_POST['group_id'] ?? 0);
    $message  = trim($_POST['message'] ?? '');

    if ($group_id <= 0 || $message === '') {
        echo json_encode(['status' => 'error', 'msg' => 'Invalid input']);
        exit;
    }

    // Insert user's message
    $stmt = $pdo->prepare("INSERT INTO group_messages (group_id, user_id, message) VALUES (?, ?, ?)");
    $stmt->execute([$group_id, $user_id, $message]);

    echo json_encode(['status' => 'ok']);
    exit;
}

// FETCH messages
if ($action === 'fetch' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $group_id = intval($_GET['group_id'] ?? 0);
    if ($group_id <= 0) {
        echo json_encode([]);
        exit;
    }

    $stmt = $pdo->prepare("
        SELECT gm.*, u.name
        FROM group_messages gm
        LEFT JOIN users u ON gm.user_id = u.id
        WHERE gm.group_id = ?
        ORDER BY gm.created_at ASC
    ");
    $stmt->execute([$group_id]);
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($messages);
    exit;
}

// FETCH group members
if ($action === 'members' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $group_id = intval($_GET['group_id'] ?? 0);
    if ($group_id <= 0) {
        echo json_encode([]);
        exit;
    }

    $stmt = $pdo->prepare("
        SELECT u.id, u.name
        FROM group_members gm
        JOIN users u ON gm.user_id = u.id
        WHERE gm.group_id = ?
    ");
    $stmt->execute([$group_id]);
    $members = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($members);
    exit;
}

echo json_encode([]);
exit;
