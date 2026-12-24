<?php
session_start();
require_once "config/db.php";

// If user is not logged in, redirect
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Validate slug
if (!isset($_GET['slug'])) {
    header("Location: career_tracks.php");
    exit();
}

$slug = $_GET['slug'];

// Fetch career track
$stmt = $pdo->prepare("SELECT * FROM career_tracks WHERE slug = ? AND is_active = 1");
$stmt->execute([$slug]);
$track = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$track) {
    echo "Career track not found!";
    exit();
}

// Fetch steps
$stmt = $pdo->prepare("SELECT * FROM track_steps WHERE track_id = ? ORDER BY step_number ASC");
$stmt->execute([$track['id']]);
$steps = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get current enrollment
$user_id = $_SESSION['user_id'];
$check = $pdo->prepare("SELECT * FROM user_tracks WHERE user_id = ?");
$check->execute([$user_id]);
$current_track = $check->fetch(PDO::FETCH_ASSOC);

// Handle join action
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($current_track) {
        // If already enrolled, remove old track
        $delete = $pdo->prepare("DELETE FROM user_tracks WHERE user_id = ?");
        $delete->execute([$user_id]);

        // Insert new track
        $join = $pdo->prepare("INSERT INTO user_tracks (user_id, track_id, current_step) VALUES (?, ?, 1)");
        $join->execute([$user_id, $track['id']]);

        // Redirect after switching
        header("Location: my_steps.php");
        exit();
    } else {
        // First enrollment
        $join = $pdo->prepare("INSERT INTO user_tracks (user_id, track_id, current_step) VALUES (?, ?, 1)");
        $join->execute([$user_id, $track['id']]);

        // Redirect after joining
        header("Location: my_steps.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($track['title']) ?> - Grow with the Flow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f7fa; font-family: Arial, sans-serif; }
        
        /* Track Header */
        .track-header {
            background: #fff;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            margin-bottom: 40px;
            text-align: center;
        }
        .track-header h2 {
            color: #2575fc;
            font-weight: bold;
        }
        .track-header p.lead {
            color: #555;
            margin-top: 10px;
        }

        /* Timeline Steps */
        .timeline {
            position: relative;
            margin: 20px 0;
            padding-left: 40px;
        }
        .timeline::before {
            content: '';
            position: absolute;
            left: 18px;
            top: 0;
            bottom: 0;
            width: 4px;
            background: #2575fc;
            border-radius: 2px;
        }
        .timeline-step {
            position: relative;
            margin-bottom: 30px;
        }
        .timeline-step::before {
            content: attr(data-step);
            position: absolute;
            left: -35px;
            top: 0;
            background: #2575fc;
            color: white;
            font-weight: bold;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        .timeline-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .timeline-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        .timeline-card h5 {
            color: #6a11cb;
        }

        /* Join Section */
        .join-section {
            background: linear-gradient(to right, #6a11cb, #2575fc);
            color: white;
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            margin-top: 50px;
        }
        .join-section button,
        .join-section a {
            margin: 10px;
        }
    </style>
</head>
<body>
<div class="container mt-4">
    <!-- Track Header -->
    <div class="track-header">
        <h2><?= htmlspecialchars($track['title']) ?> Path 🚀</h2>
        <p class="lead"><?= htmlspecialchars($track['summary']) ?></p>
        <p><strong><?= count($steps) ?> steps</strong> in this path</p>
    </div>

    <!-- Timeline Steps -->
    <h4>📌 Steps to Follow:</h4>
    <div class="timeline">
        <?php foreach ($steps as $step): ?>
            <div class="timeline-step" data-step="<?= $step['step_number'] ?>">
                <div class="timeline-card">
                    <h5><?= htmlspecialchars($step['title']) ?></h5>
                    <p><?= htmlspecialchars($step['description']) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Join Section -->
    <div class="join-section">
        <h4>Ready to start your journey? 🌟</h4>
        <form method="POST" class="d-flex justify-content-center flex-wrap">
            <?php if ($current_track && $current_track['track_id'] == $track['id']): ?>
                <a href="my_steps.php" class="btn btn-success btn-lg fw-bold">✅ Go to My Steps</a>
            <?php else: ?>
                <button type="submit" class="btn btn-light btn-lg fw-bold">✅ Join This Path</button>
            <?php endif; ?>
            <a href="career_tracks.php" class="btn btn-outline-light btn-lg fw-bold">⬅ Back</a>
        </form>
    </div>
</div>
</body>
</html>
