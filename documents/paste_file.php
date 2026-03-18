<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
require '../includes/db.php';
require '../includes/auth.php';

$targetFolder = (int)($_GET['folder'] ?? 0);

if (!isset($_SESSION['copied_file'])) {
    die("No file copied.");
}

$fileId = (int)$_SESSION['copied_file'];

/* Get original file */
$stmt = $pdo->prepare("SELECT * FROM documents WHERE id = ?");
$stmt->execute([$fileId]);
$file = $stmt->fetch();

if (!$file) {
    die("Original file not found.");
}

/* Determine correct owner */
if (!empty($file['department_id'])) {
    $owner = $file['department_id'];
} elseif (!empty($file['criteria_id'])) {
    $owner = $file['criteria_id'];
} else {
    die("Owner not found.");
}

/* Source path */
$sourcePath = __DIR__ . "/../uploads/$owner/" . $file['stored_filename'];

if (!file_exists($sourcePath)) {
    die("Source file missing.");
}

/* Ensure owner folder exists */
$ownerFolderPath = __DIR__ . "/../uploads/$owner/";
if (!is_dir($ownerFolderPath)) {
    mkdir($ownerFolderPath, 0777, true);
}

/* New stored filename */
$newStoredName = uniqid() . "_" . $file['original_filename'];
$destination   = $ownerFolderPath . $newStoredName;

/* Copy physical file */
if (!copy($sourcePath, $destination)) {
    die("Failed to copy file.");
}

/* Generate completely new unique doc_code */
do {
    $newDocCode = 'DOC' . strtoupper(substr(uniqid(), -10));

    $check = $pdo->prepare("SELECT COUNT(*) FROM documents WHERE doc_code = ?");
    $check->execute([$newDocCode]);
    $exists = $check->fetchColumn();

} while ($exists > 0);

$insert = $pdo->prepare("
    INSERT INTO documents 
    (doc_code, original_filename, stored_filename, directory_id, department_id, criteria_id, uploaded_by, uploaded_at)
    VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
");

$insert->execute([
    $newDocCode,
    $file['original_filename'],
    $newStoredName,
    $targetFolder ?: null,
    $file['department_id'],
    $file['criteria_id'],
    $_SESSION['user']['id']
]);
/* Clear session */
unset($_SESSION['copied_file']);

/* Safe redirect */
header("Location: " . ($_SERVER['HTTP_REFERER'] ?? '../dashboards/criteria.php'));
exit;