<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/**
 * STEP 1: Find the user’s current track + step
 */
$stmt = $pdo->prepare("SELECT track_id, current_step FROM user_tracks WHERE user_id = ? LIMIT 1");
$stmt->execute([$user_id]);
$userTrack = $stmt->fetch(PDO::FETCH_ASSOC);

$group = null;

if ($userTrack) {
    $track_id = $userTrack['track_id'];
    $step_id  = $userTrack['current_step'];

    /**
     * STEP 2: Ensure a group exists for this track + step
     */
    $stmt = $pdo->prepare("SELECT * FROM learning_groups WHERE track_id = ? AND step_id = ? LIMIT 1");
    $stmt->execute([$track_id, $step_id]);
    $group = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$group) {
        // Create new group automatically
        $group_name = "Group for Track {$track_id} - Step {$step_id}";
        $stmt = $pdo->prepare("INSERT INTO learning_groups (track_id, step_id, group_name) VALUES (?, ?, ?)");
        $stmt->execute([$track_id, $step_id, $group_name]);

        $group_id = $pdo->lastInsertId();
        $stmt = $pdo->prepare("SELECT * FROM learning_groups WHERE id = ?");
        $stmt->execute([$group_id]);
        $group = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * STEP 3: Ensure user is added as group member
     */
    $stmt = $pdo->prepare("SELECT id FROM group_members WHERE group_id = ? AND user_id = ? LIMIT 1");
    $stmt->execute([$group['id'], $user_id]);
    $exists = $stmt->fetch();

    if (!$exists) {
        $stmt = $pdo->prepare("INSERT INTO group_members (group_id, user_id) VALUES (?, ?)");
        $stmt->execute([$group['id'], $user_id]);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Group - Grow with the Flow</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: Arial, sans-serif; background: #f5f7fa; }
.navbar { background: linear-gradient(to right, #6a11cb, #2575fc); }
.navbar-brand, .nav-link { color: white !important; font-weight: bold; }
.chat-box { max-height: 450px; overflow-y: auto; padding: 15px; background: #fff; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); margin-bottom: 15px; }
.message { padding: 8px 12px; margin-bottom: 8px; border-radius: 8px; display:block; max-width: 85%; }
.message.self { background: #d1e7dd; margin-left: auto; text-align: right; }
.message.other { background: #f8d7da; margin-right: auto; text-align: left; }
.meta { font-size: 0.8rem; opacity: 0.8; margin-bottom: 4px; }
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

<div class="container mt-4">
<?php if ($group): ?>
    <h3>Group: <?= htmlspecialchars($group['group_name']) ?></h3>
    <div class="row mt-4">
        <div class="col-md-8">
            <div class="chat-box" id="chat-box"></div>
            <form id="chat-form">
                <div class="input-group mb-3">
                    <input type="text" id="message" class="form-control" placeholder="Type a message..." required>
                    <button class="btn btn-primary" type="submit">Send</button>
                </div>
            </form>
        </div>
        <div class="col-md-4">
            <h5>Group Members</h5>
            <ul id="group-members" class="list-group"></ul>
        </div>
    </div>
<?php else: ?>
    <div class="alert alert-info">You are not in any group yet! Please join a track first.</div>
<?php endif; ?>
</div>

<script>
const groupId = <?= $group ? (int)$group['id'] : 0 ?>;
const userId = <?= (int)$user_id ?>;

function escapeHtml(str) {
  return str.replace(/[&<>"'\/]/g, function (s) {
    const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;', '/': '&#x2F;' };
    return map[s];
  });
}

if (groupId) {
    async function loadMessages() {
        try {
            let res = await fetch('group_chat.php?action=fetch&group_id=' + groupId);
            let data = await res.json();
            const chatBox = document.getElementById('chat-box');
            chatBox.innerHTML = '';
            data.forEach(msg => {
                const div = document.createElement('div');
                div.className = 'message ' + (msg.user_id == userId ? 'self' : 'other');
                const name = escapeHtml(msg.name || 'User');
                div.innerHTML = `<div class="meta">${name}</div>${escapeHtml(msg.message)}`;
                chatBox.appendChild(div);
            });
            chatBox.scrollTop = chatBox.scrollHeight;
        } catch (err) {
            console.error(err);
        }
    }

    async function loadMembers() {
        try {
            let res = await fetch('group_chat.php?action=members&group_id=' + groupId);
            let members = await res.json();
            const list = document.getElementById('group-members');
            list.innerHTML = '';
            members.forEach(m => {
                const li = document.createElement('li');
                li.className = 'list-group-item';
                li.innerHTML = `<a href="profile.php?id=${m.id}" class="text-decoration-none">${escapeHtml(m.name)}</a>`;
                list.appendChild(li);
            });
        } catch (err) {
            console.error(err);
        }
    }

    setInterval(() => {
        loadMessages();
        loadMembers();
    }, 2000);

    loadMessages();
    loadMembers();

    document.getElementById('chat-form').addEventListener('submit', async function(e) {
        e.preventDefault();
        const message = document.getElementById('message').value.trim();
        if (!message) return;
        await fetch('group_chat.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'action=send&group_id=' + groupId + '&message=' + encodeURIComponent(message)
        });
        document.getElementById('message').value = '';
        loadMessages();
    });
}
</script>
</body>
</html>
