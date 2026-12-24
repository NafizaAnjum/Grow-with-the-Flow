<?php
session_start();
require_once "config/db.php";

// Redirect if user not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle "Mark as Completed"
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['complete_step'])) {
    $step_number = intval($_POST['step_number']);

    // Update user_tracks current_step
    $stmt = $pdo->prepare("UPDATE user_tracks SET current_step = current_step + 1 WHERE user_id = ? AND current_step = ?");
    $stmt->execute([$user_id, $step_number]);

    // Reload page to reflect the next step
    header("Location: my_steps.php");
    exit();
}

// Fetch the user's selected track + current step
$stmt = $pdo->prepare("
    SELECT ut.id AS user_track_id, ut.current_step, ct.title AS track_title, ct.slug
    FROM user_tracks ut
    JOIN career_tracks ct ON ut.track_id = ct.id
    WHERE ut.user_id = ?
    ORDER BY ut.id DESC
    LIMIT 1
");
$stmt->execute([$user_id]);
$userTrack = $stmt->fetch(PDO::FETCH_ASSOC);

// If no track selected yet
if (!$userTrack) {
    echo "<div style='text-align:center; margin-top:50px;'>
            <h3>You haven’t joined any path yet 🚀</h3>
            <a href='career_tracks.php' class='btn btn-primary mt-3'>Choose a Career Path</a>
          </div>";
    exit();
}

// Fetch steps for the selected track, ordered by step_number
$stmt = $pdo->prepare("
    SELECT * FROM track_steps 
    WHERE track_id = (SELECT id FROM career_tracks WHERE slug = ?)
    ORDER BY step_number ASC
");
$stmt->execute([$userTrack['slug']]);
$steps = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Steps - Grow with the Flow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f7fa; font-family: Arial, sans-serif; }
        .step-card {
            background: #fff;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }
        .completed { border-left: 6px solid green; }
        .current { border-left: 6px solid orange; }
    </style>
</head>
<body>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>📘 My Steps - <?= htmlspecialchars($userTrack['track_title']) ?></h2>
        <a href="dashboard.php" class="btn btn-secondary">⬅ Back to Dashboard</a>
    </div>

    <?php foreach ($steps as $step): ?>
        <?php 
            $class = "";
            if ($step['step_number'] < $userTrack['current_step']) $class = "completed";
            elseif ($step['step_number'] == $userTrack['current_step']) $class = "current";
        ?>
        <div class="step-card <?= $class ?>">
            <h5><?= htmlspecialchars($step['title']) ?></h5>
            <p><?= htmlspecialchars($step['description']) ?></p>

            <?php if ($step['step_number'] == $userTrack['current_step']): ?>
                <form method="POST">
                    <input type="hidden" name="step_number" value="<?= $step['step_number'] ?>">
                    <button type="submit" name="complete_step" class="btn btn-success btn-sm">✅ Mark as Completed</button>
                </form>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>
</body>
</html>