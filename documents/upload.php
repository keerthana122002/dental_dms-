<?php
session_start();
require '../includes/db.php';
require '../includes/auth.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['user'])) {
    die("Unauthorized");
}

if (!isset($_FILES['file']) || $_FILES['file']['error'] === 4) {
    die("No file selected");
}

$user = $_SESSION['user'];

$deptId     = $user['department_id'] ?? null;
$criteriaId = $user['criteria_id'] ?? null;
$userId     = $user['id'] ?? null;

/* ✅ EXPIRY CHECK (FIXED) */
if ($deptId) {

    $stmt = $pdo->prepare("SELECT expiry_date FROM departments WHERE id = ?");
    $stmt->execute([$deptId]);
    $expiry = $stmt->fetchColumn();

    // ❌ Not set → block upload
    if (!$expiry) {
        die("Upload not allowed. Admin has not set upload days.");
    }

    // ❌ Expired → block upload
    if (date('Y-m-d') > $expiry) {
        die("Upload period expired");
    }
}
if (!$userId) {
    die("User ID missing in session");
}

if (!$deptId && !$criteriaId) {
    die("Invalid user type");
}

/* Choose owner folder */
$ownerId = $deptId ?: $criteriaId;
$uploadDir = "../uploads/$ownerId/";

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

/* Allow ALL file types */
$original = $_FILES['file']['name'];
$stored   = uniqid() . "_" . basename($original);

if (!move_uploaded_file($_FILES['file']['tmp_name'], $uploadDir . $stored)) {
    die("Upload failed");
}

$directoryId = isset($_POST['directory_id']) && $_POST['directory_id'] !== ''
    ? $_POST['directory_id']
    : null;
$role = $_SESSION['user']['role'] ?? null;

/* DEPARTMENT USER */
if ($role === 'department_admin') {

    $stmt = $pdo->prepare("
        INSERT INTO documents
        (doc_code, department_id, criteria_id, directory_id, original_filename, stored_filename, uploaded_by)
        VALUES (?, ?, NULL, ?, ?, ?, ?)
    ");

    $stmt->execute([
        uniqid('DOC'),
        $deptId,
        $directoryId,
        $original,
        $stored,
        $userId
    ]);

    header("Location: ../dashboards/department.php");
    exit;
}

/* CRITERIA USER */
if ($role === 'criteria') {

    $stmt = $pdo->prepare("
        INSERT INTO documents
        (doc_code, department_id, criteria_id, directory_id, original_filename, stored_filename, uploaded_by)
        VALUES (?, NULL, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        uniqid('DOC'),
        $criteriaId,
        $directoryId,
        $original,
        $stored,
        $userId
    ]);

    header("Location: ../dashboards/criteria.php");
    exit;
}

die("Invalid role.");