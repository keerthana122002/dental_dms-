<?php
session_start();
require '../includes/db.php';
require '../includes/auth.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    die("Invalid request");
}

/* Check files */
$f = $pdo->prepare("SELECT COUNT(*) FROM documents WHERE directory_id = ?");
$f->execute([$id]);
if ($f->fetchColumn() > 0) {
    die("Directory not empty");
}

/* Check sub directories */
$s = $pdo->prepare("SELECT COUNT(*) FROM directories WHERE parent_id = ?");
$s->execute([$id]);
if ($s->fetchColumn() > 0) {
    die("Sub-directories exist");
}

/* Delete directory */
$pdo->prepare("DELETE FROM directories WHERE id = ?")->execute([$id]);

/* Redirect based on user type */
if (!empty($_SESSION['user']['criteria_id'])) {
    header("Location: ../dashboards/criteria.php");
    exit;
}

/* Default → department */
header("Location: ../dashboards/department.php");
exit;