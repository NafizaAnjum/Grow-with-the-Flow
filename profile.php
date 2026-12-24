<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get user id from GET parameter
$user_id = intval($_GET['id'] ?? 0);
if ($user_id <= 0) {
    die("Invalid user.");
}

$stmt = $pdo->prepare("SELECT name, username, email, profile_pic FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($user['name']) ?> - Profile</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f4f6f8; font-family: Arial, sans-serif; }
.profile-card { background: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); margin-top: 40px; text-align:center; }
.profile-pic { width: 160px; height: 160px; border-radius: 50%; object-fit: cover; border: 4px solid #2575fc; }
</style>
</head>
<body>
<div class="container">
    <div class="profile-card mx-auto">
        <img src="<?= $user['profile_pic'] ? 'uploads/profile/' . htmlspecialchars($user['profile_pic']) : 'https://via.placeholder.com/160' ?>"
             alt="Profile Picture" class="profile-pic mb-3">
        <h3><?= htmlspecialchars($user['name']) ?></h3>
        <p><strong>Username:</strong> <?= htmlspecialchars($user['username']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
        <a href="groups.php" class="btn btn-secondary mt-3">⬅ Back to Group</a>
    </div>
</div>
</body>
</html>
