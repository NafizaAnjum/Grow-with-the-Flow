<?php
session_start();
require_once "config/db.php";
// Optional: add admin check here

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $step_id = !empty($_POST['step_id']) ? intval($_POST['step_id']) : null;
    $title = trim($_POST['title'] ?? '');
    $url = trim($_POST['url'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $tags = trim($_POST['tags'] ?? '');
    $type = $_POST['type'] ?? 'article';
    $level = $_POST['level'] ?? 'beginner';
    $is_free = isset($_POST['is_free']) ? 1 : 0;
    $quality = intval($_POST['quality'] ?? 5);

    if ($title === '' || $url === '') {
        $errors[] = "Title and URL are required.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO resources (step_id,title,url,description,tags,type,level,is_free,quality_score) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$step_id, $title, $url, $desc, $tags, $type, $level, $is_free, $quality]);
        header("Location: resources.php");
        exit;
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Add Resource</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container py-4">
  <h2>Add Resource</h2>
  <?php if($errors): ?>
    <div class="alert alert-danger"><?= htmlspecialchars(implode(" | ", $errors)) ?></div>
  <?php endif; ?>
  <form method="post">
    <div class="mb-3"><label>Step ID (optional)</label><input name="step_id" class="form-control"></div>
    <div class="mb-3"><label>Title</label><input name="title" class="form-control" required></div>
    <div class="mb-3"><label>URL</label><input name="url" class="form-control" required></div>
    <div class="mb-3"><label>Description</label><textarea name="description" class="form-control"></textarea></div>
    <div class="mb-3"><label>Tags (comma separated)</label><input name="tags" class="form-control"></div>
    <div class="mb-3">
      <label>Type</label>
      <select name="type" class="form-control">
        <option value="article">Article</option><option value="video">Video</option><option value="course">Course</option>
        <option value="docs">Docs</option><option value="repo">Repo</option><option value="other">Other</option>
      </select>
    </div>
    <div class="mb-3">
      <label>Level</label>
      <select name="level" class="form-control">
        <option value="beginner">Beginner</option><option value="intermediate">Intermediate</option><option value="advanced">Advanced</option>
      </select>
    </div>
    <div class="form-check mb-3">
      <input type="checkbox" name="is_free" id="is_free" class="form-check-input" checked><label class="form-check-label" for="is_free">Free</label>
    </div>
    <div class="mb-3"><label>Quality (1-10)</label><input type="number" name="quality" class="form-control" value="5" min="1" max="10"></div>
    <button class="btn btn-primary">Add Resource</button>
    <a href="resources.php" class="btn btn-secondary ms-2">Back to list</a>
  </form>
</body>
</html>