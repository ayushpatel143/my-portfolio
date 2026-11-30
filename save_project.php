<?php
require_once '../functions.php';
admin_required();

$id = (int)($_POST['id'] ?? 0);
$title = trim($_POST['title'] ?? '');
$tech = trim($_POST['tech'] ?? '');
$desc = trim($_POST['description'] ?? '');
$img = trim($_POST['image_url'] ?? '');
$url = trim($_POST['project_url'] ?? '');

if ($title === '' || $desc === '') {
    die('Title and description are required. <a href="index.php">Back</a>');
}

// Upload image selected from the computer.
if (isset($_FILES['project_image']) && $_FILES['project_image']['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['project_image']['error'] !== UPLOAD_ERR_OK) {
        die('Image upload failed. <a href="index.php">Back</a>');
    }

    if ($_FILES['project_image']['size'] > 5 * 1024 * 1024) {
        die('Image must be 5 MB or smaller. <a href="index.php">Back</a>');
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif'
    ];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES['project_image']['tmp_name']);
    if (!isset($allowed[$mime])) {
        die('Only JPG, PNG, WEBP or GIF images are allowed. <a href="index.php">Back</a>');
    }

    $uploadDir = dirname(__DIR__) . '/uploads/projects/';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
        die('Could not create upload folder. <a href="index.php">Back</a>');
    }

    $filename = 'project_' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($_FILES['project_image']['tmp_name'], $uploadDir . $filename)) {
        die('Could not save the uploaded image. <a href="index.php">Back</a>');
    }
    $img = '../uploads/projects/' . $filename;
}

// When editing without a new image or URL, keep the existing image.
if ($id && $img === '') {
    $old = $pdo->prepare('SELECT image_url FROM projects WHERE id = ?');
    $old->execute([$id]);
    $oldImage = $old->fetchColumn();
    $img = $oldImage ?: '';
}

if ($id) {
    $s = $pdo->prepare('UPDATE projects SET title=?, slug=?, tech=?, description=?, image_url=?, project_url=? WHERE id=?');
    $s->execute([$title, slugify($title) . '-' . $id, $tech, $desc, $img, $url, $id]);
} else {
    $slug = slugify($title);
    $n = 0;
    while (true) {
        $q = $pdo->prepare('SELECT id FROM projects WHERE slug=?');
        $q->execute([$slug]);
        if (!$q->fetch()) break;
        $slug = slugify($title) . '-' . (++$n);
    }
    $s = $pdo->prepare('INSERT INTO projects(title,slug,tech,description,image_url,project_url) VALUES(?,?,?,?,?,?)');
    $s->execute([$title, $slug, $tech, $desc, $img, $url]);
}

header('Location: index.php?ok=1');
exit;
