<?php
session_start();
require '../includes/db.php';
require '../includes/auth.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit;
}

$user = $_SESSION['user'];

$deptId = $user['department_id'] ?? null;
$criteriaId = $user['criteria_id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $parentId = (int)$_POST['parent_id'];

    /* Check parent directory based on user type */

    if ($criteriaId) {

        $check = $pdo->prepare("
            SELECT id FROM directories
            WHERE id = ? AND criteria_id = ?
        ");
        $check->execute([$parentId, $criteriaId]);

    } else {

        $check = $pdo->prepare("
            SELECT id FROM directories
            WHERE id = ? AND department_id = ?
        ");
        $check->execute([$parentId, $deptId]);

    }

    if (!$check->fetch()) {
        die("Invalid directory");
    }

    /* Insert sub directory */

    if ($name !== '') {

        if ($criteriaId) {

            $stmt = $pdo->prepare("
                INSERT INTO directories (name, criteria_id, parent_id)
                VALUES (?, ?, ?)
            ");
            $stmt->execute([$name, $criteriaId, $parentId]);

        } else {

            $stmt = $pdo->prepare("
                INSERT INTO directories (name, department_id, parent_id)
                VALUES (?, ?, ?)
            ");
            $stmt->execute([$name, $deptId, $parentId]);

        }

    }
}

/* Redirect properly */

if ($criteriaId) {
    header("Location: ../dashboards/criteria.php");
} else {
    header("Location: ../dashboards/department.php");
}

exit;