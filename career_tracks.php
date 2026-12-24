<?php
session_start();
require_once "config/db.php";

// If user is not logged in, redirect
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch active career tracks
$stmt = $pdo->query("SELECT * FROM career_tracks WHERE is_active = 1 ORDER BY id ASC");
$tracks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Career Paths - Grow with the Flow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f7fa; font-family: Arial, sans-serif; }
        .track-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="top-bar">
            <h2>Available Career Paths 🚀</h2>
            <a href="dashboard.php" class="btn btn-secondary">⬅ Back to Dashboard</a>
        </div>
        <div class="row">
            <?php foreach ($tracks as $track): ?>
                <div class="col-md-6">
                    <div class="track-card">
                        <h4><?= htmlspecialchars($track['title']) ?></h4>
                        <p><?= htmlspecialchars($track['summary']) ?></p>
                        <a href="track_steps.php?slug=<?= urlencode($track['slug']) ?>" class="btn btn-primary">View Details</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>