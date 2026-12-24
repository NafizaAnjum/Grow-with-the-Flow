<?php
session_start();
require_once "config/db.php";

// Protect admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$message = "";

// --- Add Step ---
if (isset($_POST['add_step'])) {
    $track_id = intval($_POST['track_id']);
    $step_number = intval($_POST['step_number']);
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);

    if ($track_id && $step_number && $title) {
        $stmt = $pdo->prepare("INSERT INTO track_steps (track_id, step_number, title, description) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$track_id, $step_number, $title, $description])) {
            $message = "✅ Step added successfully!";

            // --- Get track name ---
            $track_name = $pdo->query("SELECT title FROM career_tracks WHERE id = $track_id")->fetchColumn();

            // --- Notification ---
            $notif_msg = "New step '$title' added in '$track_name' track!";
            $stmt_notif = $pdo->prepare("INSERT INTO notifications (user_id, title, message) VALUES (NULL, ?, ?)");
            $stmt_notif->execute(["New Step Added", $notif_msg]);
        } else {
            $message = "❌ Failed to add step.";
        }
    }
}

// --- Delete Step ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM track_steps WHERE id = ?");
    if ($stmt->execute([$id])) {
        $message = "✅ Step deleted successfully!";
    } else {
        $message = "❌ Failed to delete step.";
    }
}

// --- Fetch all tracks ---
$tracks = $pdo->query("SELECT id, title FROM career_tracks ORDER BY title ASC")->fetchAll(PDO::FETCH_ASSOC);

// --- Fetch all steps ---
$stmt = $pdo->query("SELECT s.*, t.title AS track_title FROM track_steps s JOIN career_tracks t ON s.track_id = t.id ORDER BY s.track_id, s.step_number ASC");
$steps = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Track Steps</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h2>📌 Manage Track Steps</h2>
    <p>Welcome, <strong><?= htmlspecialchars($_SESSION['admin_username']) ?></strong></p>

    <?php if ($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <!-- Add Step Form -->
    <div class="card p-3 mb-4">
        <h4>Add New Step</h4>
        <form method="POST">
            <div class="mb-3">
                <label>Track</label>
                <select name="track_id" class="form-control" required>
                    <option value="">-- Select Track --</option>
                    <?php foreach ($tracks as $track): ?>
                        <option value="<?= $track['id'] ?>"><?= htmlspecialchars($track['title']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label>Step Number</label>
                <input type="number" name="step_number" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Step Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control"></textarea>
            </div>
            <button type="submit" name="add_step" class="btn btn-success">Add Step</button>
        </form>
    </div>

    <!-- Step List -->
    <h4>Existing Steps</h4>
    <table class="table table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>Track</th>
            <th>Step #</th>
            <th>Title</th>
            <th>Description</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($steps as $step): ?>
            <tr>
                <td><?= $step['id'] ?></td>
                <td><?= htmlspecialchars($step['track_title']) ?></td>
                <td><?= $step['step_number'] ?></td>
                <td><?= htmlspecialchars($step['title']) ?></td>
                <td><?= htmlspecialchars($step['description']) ?></td>
                <td>
                    <a href="?delete=<?= $step['id'] ?>" class="btn btn-sm btn-danger"
                       onclick="return confirm('Delete this step?');">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <a href="admin_dashboard.php" class="btn btn-secondary">⬅ Back to Dashboard</a>
</div>
</body>
</html>