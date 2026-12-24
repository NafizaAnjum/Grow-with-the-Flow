<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$msg = "";

// Handle profile picture upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_pic'])) {
    $file = $_FILES['profile_pic'];

    if ($file['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array(strtolower($ext), $allowed)) {
            $newName = time() . "_" . basename($file['name']);
            $uploadPath = "uploads/profile/" . $newName;

            if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                // Delete old profile pic if not default
                $stmt = $pdo->prepare("SELECT profile_pic FROM users WHERE id = ?");
                $stmt->execute([$user_id]);
                $oldPic = $stmt->fetchColumn();
                if ($oldPic && $oldPic !== 'default.png' && file_exists("uploads/profile/".$oldPic)) {
                    unlink("uploads/profile/".$oldPic);
                }

                // Save in DB
                $stmt = $pdo->prepare("UPDATE users SET profile_pic = ? WHERE id = ?");
                $stmt->execute([$newName, $user_id]);
                $msg = "Profile picture updated successfully!";
            } else {
                $msg = "Error uploading file.";
            }
        } else {
            $msg = "Only JPG, JPEG, PNG, and GIF files are allowed.";
        }
    } else {
        $msg = "Upload error.";
    }
}

// Fetch current user info
$stmt = $pdo->prepare("SELECT name, username, email, profile_pic FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile - Grow with the Flow</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
body { background: #f4f6f8; font-family: Arial, sans-serif; }
.navbar { background: linear-gradient(to right, #6a11cb, #2575fc); }
.navbar-brand, .nav-link { color: white !important; font-weight: 600; }
.profile-card {
    background: #fff; padding: 30px; border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1); margin-top: 40px; text-align:center;
}
.profile-pic-wrapper { position: relative; display: inline-block; }
.profile-pic {
    width: 160px; height: 160px; border-radius: 50%;
    object-fit: cover; border: 4px solid #2575fc; transition: all 0.3s;
}
.profile-pic-wrapper:hover .edit-icon { opacity: 1; cursor: pointer; }
.edit-icon {
    position: absolute; bottom: 0; right: 0; background: #2575fc;
    color: #fff; padding: 6px 10px; border-radius: 50%;
    opacity: 0; transition: all 0.3s;
}
input[type=file] { display: none; }
.profile-info { margin-top: 20px; }
.profile-info p { font-size: 1rem; margin-bottom: 8px; }
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">Grow with the Flow</a>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
        </ul>
    </div>
</nav>

<div class="container">
    <div class="profile-card mx-auto">
        <div class="profile-pic-wrapper">
            <img src="<?= $user['profile_pic'] ? 'uploads/profile/' . htmlspecialchars($user['profile_pic']) : 'https://via.placeholder.com/160' ?>"
                 alt="Profile Picture" class="profile-pic" id="profilePicPreview">
            <label for="profileUpload" class="edit-icon"><i class="fas fa-camera"></i></label>
        </div>

        <?php if ($msg): ?>
            <div class="alert alert-info mt-3"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <input type="file" name="profile_pic" id="profileUpload" accept="image/*" onchange="this.form.submit()">
        </form>

        <div class="profile-info mt-4">
            <h3><?= htmlspecialchars($user['name']) ?></h3>
            <p><i class="fas fa-user"></i> <?= htmlspecialchars($user['username']) ?></p>
            <p><i class="fas fa-envelope"></i> <?= htmlspecialchars($user['email']) ?></p>
        </div>
    </div>
</div>

<script>
const profileUpload = document.getElementById('profileUpload');
const profilePicPreview = document.getElementById('profilePicPreview');
profileUpload.addEventListener('change', function(e){
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e){
            profilePicPreview.src = e.target.result;
        }
        reader.readAsDataURL(file);
    }
});
</script>
</body>
</html>
