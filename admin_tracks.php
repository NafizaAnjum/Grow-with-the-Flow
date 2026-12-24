<?php
session_start();
require_once "config/db.php";

// Protect admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$message = "";

// --- Add Track ---
if (isset($_POST['add_track'])) {
    $slug = strtolower(trim($_POST['slug']));
    $title = trim($_POST['title']);
    $summary = trim($_POST['summary']);

    if ($slug && $title) {
        $stmt = $pdo->prepare("INSERT INTO career_tracks (slug, title, summary) VALUES (?, ?, ?)");
        if ($stmt->execute([$slug, $title, $summary])) {
            $message = "✅ Track added successfully!";

            // --- Notification for all users ---
            $notif_msg = "New career track '$title' has been added!";
            $stmt_notif = $pdo->prepare("INSERT INTO notifications (user_id, title, message) VALUES (NULL, ?, ?)");
            $stmt_notif->execute(["New Track Added", $notif_msg]);
        } else {
            $message = "❌ Failed to add track.";
        }
    }
}

// --- Delete Track ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM career_tracks WHERE id = ?");
    if ($stmt->execute([$id])) {
        $message = "✅ Track deleted successfully!";
    } else {
        $message = "❌ Failed to delete track.";
    }
}

// --- Fetch all tracks ---
$stmt = $pdo->query("SELECT * FROM career_tracks ORDER BY created_at DESC");
$tracks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Career Tracks</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h2>📌 Manage Career Tracks</h2>
    <p>Welcome, <strong><?= htmlspecialchars($_SESSION['admin_username']) ?></strong></p>

    <?php if ($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <!-- Add Track Form -->
    <div class="card p-3 mb-4">
        <h4>Add New Track</h4>
        <form method="POST">
            <div class="mb-3">
                <label>Slug (unique, e.g., web-development)</label>
                <input type="text" name="slug" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Summary</label>
                <textarea name="summary" class="form-control"></textarea>
            </div>
            <button type="submit" name="add_track" class="btn btn-success">Add Track</button>
        </form>
    </div>

    <!-- Track List -->
    <h4>Existing Tracks</h4>
    <table class="table table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>Slug</th>
            <th>Title</th>
            <th>Summary</th>
            <th>Status</th>
            <th>Created</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($tracks as $track): ?>
            <tr>
                <td><?= $track['id'] ?></td>
                <td><?= htmlspecialchars($track['slug']) ?></td>
                <td><?= htmlspecialchars($track['title']) ?></td>
                <td><?= htmlspecialchars($track['summary']) ?></td>
                <td><?= $track['is_active'] ? "✅ Active" : "❌ Inactive" ?></td>
                <td><?= $track['created_at'] ?></td>
                <td>
                    <a href="?delete=<?= $track['id'] ?>" class="btn btn-sm btn-danger"
                       onclick="return confirm('Delete this track?');">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <a href="admin_dashboard.php" class="btn btn-secondary">⬅ Back to Dashboard</a>
</div>
</body>
</html>