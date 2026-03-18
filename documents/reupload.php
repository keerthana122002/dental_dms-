<?php
require '../includes/db.php';
require '../includes/auth.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT original_filename FROM documents WHERE id = ?");
$stmt->execute([$id]);
$doc = $stmt->fetch();

if (!$doc) die("Not found");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newName = uniqid().'_'.$_FILES['file']['name'];
    move_uploaded_file($_FILES['file']['tmp_name'], __DIR__.'/../uploads/'.$newName);

    $pdo->prepare("UPDATE documents SET stored_filename=?, original_filename=?, uploaded_at=NOW() WHERE id=?")
        ->execute([$newName, $_FILES['file']['name'], $id]);

    header("Location: ../dashboards/department.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Replace File</title>
    <link rel="stylesheet" href="../assets/css/document.css">
</head>
<body>
<form method="post" enctype="multipart/form-data">
    <p>Current file: <b><?= htmlspecialchars($doc['original_filename']) ?></b></p>
    <input type="file" name="file" required>
    <button type="submit">Replace File</button>
</form>
</body>
</html>