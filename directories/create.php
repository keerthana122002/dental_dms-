<?php
session_start();
require '../includes/db.php';
require '../includes/auth.php';

if (!isset($_SESSION['user'])) {
    die("Unauthorized");
}

$user = $_SESSION['user'];

$deptId     = $user['department_id'] ?? null;
$criteriaId = $user['criteria_id'] ?? null;

$name = trim($_POST['name'] ?? '');

if ($name === '') {
    die("Folder name missing");
}

if ($deptId) {

    // Department folder
    $stmt = $pdo->prepare("
        INSERT INTO directories (name, department_id, criteria_id, parent_id)
        VALUES (?, ?, NULL, NULL)
    ");
    $stmt->execute([$name, $deptId]);

    header("Location: ../dashboards/department.php");
    exit;
}

if ($criteriaId) {

    // Criteria folder
    $stmt = $pdo->prepare("
        INSERT INTO directories (name, department_id, criteria_id, parent_id)
        VALUES (?, NULL, ?, NULL)
    ");
    $stmt->execute([$name, $criteriaId]);

    header("Location: ../dashboards/criteria.php");
    exit;
}

die("Invalid user type");