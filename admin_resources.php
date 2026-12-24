<?php
session_start();
require_once "config/db.php";

// Protect admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$message = "";

// --- Add Resource ---
if (isset($_POST['add_resource'])) {
    $step_id = intval($_POST['step_id']);
    $title = trim($_POST['title']);
    $url = trim($_POST['url']);

    if ($step_id && $title && $url) {
        $stmt = $pdo->prepare("INSERT INTO resources (step_id, title, url) VALUES (?, ?, ?)");
        if ($stmt->execute([$step_id, $title, $url])) {
            $message = "✅ Resource added successfully!";

            // --- Get track & step names ---
            $stmt_names = $pdo->prepare("SELECT s.title AS step_name, t.title AS track_name 
                                         FROM track_steps s 
                                         JOIN career_tracks t ON s.track_id = t.id 
                                         WHERE s.id = ?");
            $stmt_names->execute([$step_id]);
            $names = $stmt_names->fetch(PDO::FETCH_ASSOC);

            // --- Notification ---
            $notif_msg = "New resource '$title' added in '{$names['track_name']}' → '{$names['step_name']}'!";
            $stmt_notif = $pdo->prepare("INSERT INTO notifications (user_id, title, message) VALUES (NULL, ?, ?)");
            $stmt_notif->execute(["New Resource Added", $notif_msg]);
        } else {
            $message = "❌ Failed to add resource.";
        }
    }
}

// --- Delete Resource ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM resources WHERE id = ?");
    if ($stmt->execute([$id])) {
        $message = "✅ Resource deleted successfully!";
    } else {
        $message = "❌ Failed to delete resource.";
    }
}

// --- Fetch steps for dropdown ---
$steps = $pdo->query("SELECT s.id, s.title, t.title AS track_title 
                      FROM track_steps s 
                      JOIN career_tracks t ON s.track_id = t.id 
                      ORDER BY t.title, s.step_number")->fetchAll(PDO::FETCH_ASSOC);

// --- Fetch resources ---
$stmt = $pdo->query("SELECT r.*, s.title AS step_title, t.title AS track_title 
                     FROM resources r 
                     JOIN track_steps s ON r.step_id = s.id 
                     JOIN career_tracks t ON s.track_id = t.id
                     ORDER BY r.id DESC");
$resources = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Resources</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h2>📌 Manage Resources</h2>
    <p>Welcome, <strong><?= htmlspecialchars($_SESSION['admin_username']) ?></strong></p>

    <?php if ($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <!-- Add Resource Form -->
    <div class="card p-3 mb-4">
        <h4>Add New Resource</h4>
        <form method="POST">
            <div class="mb-3">
                <label>Step</label>
                <select name="step_id" class="form-control" required>
                    <option value="">-- Select Step --</option>
                    <?php foreach ($steps as $step): ?>
                        <option value="<?= $step['id'] ?>">
                            <?= htmlspecialchars($step['track_title'] . " → " . $step['title']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label>Resource Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Resource URL</label>
                <input type="url" name="url" class="form-control" required>
            </div>
            <button type="submit" name="add_resource" class="btn btn-success">Add Resource</button>
        </form>
    </div>

    <!-- Resource List -->
    <h4>Existing Resources</h4>
    <table class="table table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>Track</th>
            <th>Step</th>
            <th>Title</th>
            <th>URL</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($resources as $res): ?>
            <tr>
                <td><?= $res['id'] ?></td>
                <td><?= htmlspecialchars($res['track_title']) ?></td>
                <td><?= htmlspecialchars($res['step_title']) ?></td>
                <td><?= htmlspecialchars($res['title']) ?></td>
                <td><a href="<?= htmlspecialchars($res['url']) ?>" target="_blank">View</a></td>
                <td>
                    <a href="?delete=<?= $res['id'] ?>" class="btn btn-sm btn-danger"
                       onclick="return confirm('Delete this resource?');">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <a href="admin_dashboard.php" class="btn btn-secondary">⬅ Back to Dashboard</a>
</div>
</body>
</html>