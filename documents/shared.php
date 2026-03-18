<?php
require '../includes/db.php';

$token = $_GET['token'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM documents WHERE share_token = ?");
$stmt->execute([$token]);
$file = $stmt->fetch();

if (!$file) die("Invalid or expired link");

$folder = $file['department_id'] ?? $file['criteria_id'] ?? '';
$path = __DIR__ . "/../uploads/{$folder}/" . $file['stored_filename'];
if (!file_exists($path)) die("Missing");

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $path);
finfo_close($finfo);

header('Content-Type: '.$mime);
header('Content-Disposition: inline; filename="'.$file['original_filename'].'"');
readfile($path);
exit;
