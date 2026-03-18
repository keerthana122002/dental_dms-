<?php
session_start();
require '../includes/db.php';
require '../includes/auth.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM documents WHERE id=?");
$stmt->execute([$id]);
$doc = $stmt->fetch();

if ($doc) {

    $stored = $doc['stored_filename'];

    /* Check if file used elsewhere */
    $check = $pdo->prepare("SELECT COUNT(*) FROM documents WHERE stored_filename=?");
    $check->execute([$stored]);
    $count = $check->fetchColumn();

    /* Detect folder */
    $folder = $doc['department_id'] ?? $doc['criteria_id'] ?? '';
    $path = "../uploads/{$folder}/{$stored}";

    /* Delete physical file ONLY if no duplicates */
    if ($count <= 1 && file_exists($path)) {
        unlink($path);
    }

    /* Delete DB record */
    $pdo->prepare("DELETE FROM documents WHERE id=?")->execute([$id]);
}

/* Redirect */
header("Location: " . $_SERVER['HTTP_REFERER']);
exit;
?>