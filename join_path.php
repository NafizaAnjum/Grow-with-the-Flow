<?php
session_start();
require_once "config/db.php";

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['track_id'])) {
    $track_id = $_POST['track_id'];

    // 1️⃣ Find the first step for this track
    $stmt = $pdo->prepare("SELECT * FROM track_steps WHERE track_id = ? ORDER BY step_number ASC LIMIT 1");
    $stmt->execute([$track_id]);
    $first_step = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($first_step) {
        $step_id = $first_step['id'];

        // 2️⃣ Add to my_steps if not already enrolled
        $check = $pdo->prepare("SELECT * FROM my_steps WHERE user_id = ? AND track_id = ?");
        $check->execute([$user_id, $track_id]);
        if (!$check->fetch()) {
            $insert = $pdo->prepare("INSERT INTO my_steps (user_id, track_id, step_id) VALUES (?, ?, ?)");
            $insert->execute([$user_id, $track_id, $step_id]);
        }

        // 3️⃣ Check if a learning group exists for this step
        $stmt = $pdo->prepare("SELECT id FROM learning_groups WHERE track_id = ? AND step_id = ? LIMIT 1");
        $stmt->execute([$track_id, $step_id]);
        $group = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($group) {
            $group_id = $group['id'];
        } else {
            // Create a new group
            $group_name = "Group for Track $track_id - Step " . $first_step['step_number'];
            $create = $pdo->prepare("INSERT INTO learning_groups (track_id, step_id, group_name) VALUES (?, ?, ?)");
            $create->execute([$track_id, $step_id, $group_name]);
            $group_id = $pdo->lastInsertId();
        }

        // 4️⃣ Ensure user is in group_members
        $stmt = $pdo->prepare("SELECT * FROM group_members WHERE group_id = ? AND user_id = ?");
        $stmt->execute([$group_id, $user_id]);
        if (!$stmt->fetch()) {
            $add = $pdo->prepare("INSERT INTO group_members (group_id, user_id) VALUES (?, ?)");
            $add->execute([$group_id, $user_id]);
        }

        // 5️⃣ Redirect
        header("Location: groups.php");
        exit();
    } else {
        echo "<p>This track has no steps yet!</p>";
        echo '<a href="career_tracks.php">Back</a>';
    }
} else {
    header("Location: career_tracks.php");
    exit();
}