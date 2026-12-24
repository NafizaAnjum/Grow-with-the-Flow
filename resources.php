<?php

session_start();

require_once "config/db.php";



if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");

    exit;

}

$user_id = $_SESSION['user_id'];



// Get user's current step and track

$stmt = $pdo->prepare("SELECT track_id, current_step FROM user_tracks WHERE user_id = ? LIMIT 1");

$stmt->execute([$user_id]);

$ut = $stmt->fetch(PDO::FETCH_ASSOC);



$step_id = $ut['current_step'] ?? null;



$resources = [];

if ($step_id) {

    $stmt = $pdo->prepare("SELECT id, title, url, description, tags, type, level, is_free, quality_score, created_at 

                           FROM resources 

                           WHERE step_id = ? 

                           ORDER BY quality_score DESC, created_at DESC");

    $stmt->execute([$step_id]);

    $resources = $stmt->fetchAll(PDO::FETCH_ASSOC);

}

?>

<!doctype html>

<html lang="en">

<head>

<meta charset="utf-8">

<title>Resources for your step</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="p-4">

<div class="container">

    <h3>Resources — your current step</h3>



    <div class="d-flex justify-content-between align-items-center mb-3">

        <a href="dashboard.php" class="btn btn-sm btn-secondary">⬅ Back to Dashboard</a>

        <a href="add_resource.php" class="btn btn-sm btn-primary">➕ Add Resource</a>

    </div>



    <?php if (!$step_id): ?>

        <div class="alert alert-info">You haven't joined any track yet. Join a path to see resources.</div>

    <?php else: ?>

        <?php if (empty($resources)): ?>

            <div class="alert alert-warning">No resources found for your current step yet.</div>

        <?php else: ?>

            <table class="table table-striped table-bordered">

                <thead>

                    <tr>

                        <th>Title</th>

                        <th>Description</th>

                        <th>Type</th>

                        <th>Level</th>

                        <th>Free</th>

                        <th>Quality</th>

                        <th>Added</th>

                    </tr>

                </thead>

                <tbody>

                <?php foreach ($resources as $r): ?>

                    <tr>

                        <td><a href="<?= htmlspecialchars($r['url']) ?>" target="_blank"><?= htmlspecialchars($r['title']) ?></a></td>

                        <td><?= nl2br(htmlspecialchars($r['description'])) ?></td>

                        <td><?= htmlspecialchars($r['type']) ?></td>

                        <td><?= htmlspecialchars($r['level']) ?></td>

                        <td><?= $r['is_free'] ? 'Yes' : 'No' ?></td>

                        <td><?= (int)$r['quality_score'] ?></td>

                        <td><?= htmlspecialchars($r['created_at']) ?></td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        <?php endif; ?>

    <?php endif; ?>

</div>

</body>

</html>