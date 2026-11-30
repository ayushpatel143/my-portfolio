<?php
require_once '../functions.php';
admin_required();

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM projects WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}
$projects = $pdo->query('SELECT * FROM projects ORDER BY id DESC')->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>AP Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="admin.css">
</head>
<body>
<nav class="admin-nav">
    <b>AP ADMIN</b>
    <div>Welcome, <?= e($_SESSION['admin_user']) ?> · <a href="../index.php">View Site</a> · <a href="logout.php">Logout</a></div>
</nav>

<main class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><div class="eyebrow">PROJECT CONTROL</div><h1><?= $edit ? 'EDIT PROJECT' : 'ADD PROJECT' ?></h1></div>
        <?php if ($edit): ?><a class="btn btn-outline-dark" href="index.php">+ New Project</a><?php endif; ?>
    </div>

    <?php if (isset($_GET['ok'])): ?><div class="alert alert-success">Project saved successfully.</div><?php endif; ?>
    <?php if (isset($_GET['deleted'])): ?><div class="alert alert-success">Project deleted.</div><?php endif; ?>
    <?php if (isset($_GET['error'])): ?><div class="alert alert-danger"><?= e($_GET['error']) ?></div><?php endif; ?>

    <form class="project-form" method="post" action="save_project.php" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">

        <input name="title" placeholder="Project title" value="<?= e($edit['title'] ?? '') ?>" required>
        <input name="tech" placeholder="HTML • CSS • JavaScript" value="<?= e($edit['tech'] ?? '') ?>">

        <label class="file-upload-label">
            PROJECT IMAGE FROM COMPUTER
            <input type="file" name="project_image" accept="image/jpeg,image/png,image/webp,image/gif">
        </label>
        <?php if (!empty($edit['image_url'])): ?>
            <div class="current-image">
                <span>Current image:</span>
                <img src="<?= e($edit['image_url']) ?>" alt="Current project image">
            </div>
        <?php endif; ?>

        <input name="image_url" placeholder="Image URL (optional)" value="<?= e($edit['image_url'] ?? '') ?>">
        <input name="project_url" placeholder="Live project URL (optional)" value="<?= e($edit['project_url'] ?? '') ?>">
        <textarea name="description" rows="4" placeholder="Project description" required><?= e($edit['description'] ?? '') ?></textarea>
        <button class="btn-main" type="submit">SAVE PROJECT ↗</button>
    </form>

    <h2 class="mt-5">Your Projects</h2>
    <div class="table-responsive">
    <table class="table align-middle">
        <thead><tr><th>Project</th><th>Technology</th><th>Preview</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($projects as $project): ?>
        <tr>
            <td><b><?= e($project['title']) ?></b><br><small><?= e($project['description']) ?></small></td>
            <td><?= e($project['tech']) ?></td>
            <td>
                <?php if ($project['image_url']): ?>
                    <img class="thumb" src="<?= e($project['image_url']) ?>" alt="Project preview">
                <?php else: ?><span class="noimg">No image</span><?php endif; ?>
            </td>
            <td class="actions"><a class="btn btn-sm btn-dark" href="?edit=<?= $project['id'] ?>">Edit</a> <a class="btn btn-sm btn-outline-danger" href="delete_project.php?id=<?= $project['id'] ?>" onclick="return confirm('Delete this project?')">Delete</a></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</main>
</body>
</html>
