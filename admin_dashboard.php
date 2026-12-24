<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f5f7fa;
            font-family: 'Arial', sans-serif;
        }
        .dashboard-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            text-align: center;
            padding: 20px;
        }
        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.2);
        }
        .card i {
            font-size: 40px;
            color: #2575fc;
            margin-bottom: 15px;
        }
        .logout-btn {
            margin-top: 30px;
            display: block;
            width: 200px;
            margin-left: auto;
            margin-right: auto;
        }
    </style>
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="p-4">
<div class="container">
    <div class="dashboard-header">
        <h2>Welcome, <?= htmlspecialchars($_SESSION['admin_username']) ?> </h2>
        <p class="text-muted">You are logged in as <strong>Admin</strong>.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <a href="admin_tracks.php" class="text-decoration-none">
                <div class="card">
                    <i class="bi bi-diagram-3-fill"></i>
                    <h5>Manage Career Tracks</h5>
                    <p class="text-muted">Add, update or delete tracks.</p>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="admin_steps.php" class="text-decoration-none">
                <div class="card">
                    <i class="bi bi-list-task"></i>
                    <h5>Manage Track Steps</h5>
                    <p class="text-muted">Organize learning steps easily.</p>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="admin_resources.php" class="text-decoration-none">
                <div class="card">
                    <i class="bi bi-journal-bookmark-fill"></i>
                    <h5>Manage Resources</h5>
                    <p class="text-muted">Maintain helpful resources.</p>
                </div>
            </a>
        </div>
    </div>

    <a href="logout.php" class="btn btn-danger logout-btn">Logout</a>
</div>
</body>
</html>
