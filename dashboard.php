<?php
session_start();

// If user is not logged in, redirect to login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_name = $_SESSION['name'];
$username = $_SESSION['username'];
$user_email = $_SESSION['email'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Grow with the Flow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <style>
        body {
            background: #f5f7fa;
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(to right, #6a11cb, #2575fc);
            padding: 0.8rem 2rem;
        }
        .navbar-brand, .nav-link {
            color: white !important;
            font-weight: bold;
        }
        .nav-item {
            position: relative;
        }

        /* Notification Bell */
        .notification {
            position: relative;
            cursor: pointer;
        }
        .notification .badge {
            position: absolute;
            top: -5px;
            right: -10px;
            background: red;
            color: white;
            padding: 3px 7px;
            border-radius: 50%;
            font-size: 12px;
        }
        .notification-dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: 40px;
            background: #fff;
            width: 300px;
            max-height: 400px;
            overflow-y: auto;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            border-radius: 8px;
            z-index: 1000;
        }
        .notification-dropdown .item {
            padding: 10px 15px;
            border-bottom: 1px solid #eee;
        }
        .notification-dropdown .item:last-child {
            border-bottom: none;
        }
        .notification-dropdown .item.unread {
            background: #eef2ff;
        }

        /* Dashboard Content */
        .container {
            max-width: 1200px;
            margin: 30px auto;
        }
        .dashboard-box {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
            text-align: center;
        }

        /* Cards Section */
        .dashboard-card {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .dashboard-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.2);
        }
        .dashboard-card h4 {
            color: #2575fc;
            margin-bottom: 10px;
        }

        /* Info Section */
        .info-section {
            margin-top: 30px;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }
        .info-section h3 {
            color: #6a11cb;
            margin-bottom: 15px;
        }
        .info-section ul {
            list-style-type: disc;
            padding-left: 20px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">Grow with the Flow</a>
            <div class="collapse navbar-collapse justify-content-end">
                <ul class="navbar-nav align-items-center">
                    <!-- Notification -->
                    <li class="nav-item dropdown notification">
                        <span class="nav-link"><i class="bi bi-bell" style="font-size: 20px;"></i><span class="badge" id="notification-count">0</span></span>
                        <div class="notification-dropdown" id="notification-dropdown">
                            <div class="text-center p-2">Loading...</div>
                        </div>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="my_profile.php">Profile</a></li>
                    <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Dashboard Content -->
    <div class="container">
        <div class="dashboard-box">
            <h2>Welcome, <?php echo htmlspecialchars($user_name); ?> </h2>
            <p>Explore your career journey with peers 🚀</p>
        </div>

        <!-- Cards Section -->
        <div class="row g-4 mt-4">
            <div class="col-md-3">
                <div class="dashboard-card">
                    <h4>👨‍💻 Career Paths</h4>
                    <p>Explore structured learning tracks.</p>
                    <a href="career_tracks.php" class="btn btn-primary btn-sm">Go</a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="dashboard-card">
                    <h4>📌 My Steps</h4>
                    <p>Track your progress and milestones.</p>
                    <a href="my_steps.php" class="btn btn-success btn-sm">Go</a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="dashboard-card">
                    <h4>💬 Group</h4>
                    <p>Collaborate and chat with peers.</p>
                    <a href="groups.php" class="btn btn-warning btn-sm">Go</a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="dashboard-card">
                    <h4>📚 Resources</h4>
                    <p>Access curated courses & articles.</p>
                    <a href="resources.php" class="btn btn-info btn-sm">Go</a>
                </div>
            </div>
        </div>

    

    <script>
        $(document).ready(function() {
            // Toggle dropdown on click
            $(".notification").click(function() {
                $("#notification-dropdown").toggle();
            });

            // Fetch notifications every 5 seconds
            function fetchNotifications() {
                $.ajax({
                    url: 'fetch_notifications.php',
                    method: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        let dropdown = $("#notification-dropdown");
                        dropdown.empty();

                        if(data.notifications.length === 0){
                            dropdown.append('<div class="text-center p-2">No notifications</div>');
                        } else {
                            data.notifications.forEach(function(n){
                                let itemClass = n.is_read == 0 ? 'item unread' : 'item';
                                dropdown.append('<div class="'+itemClass+'"><strong>'+n.title+'</strong><br>'+n.message+'<br><small>'+n.created_at+'</small></div>');
                            });
                        }

                        $("#notification-count").text(data.unread_count);
                    }
                });
            }

            fetchNotifications();
            setInterval(fetchNotifications, 5000); // refresh every 5 seconds
        });
    </script>
    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</body>
</html>
