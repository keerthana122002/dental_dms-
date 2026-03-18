<?php
session_start();
require __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$role = $_POST['role'] ?? '';
$department_id = $_POST['department_id'] ?? null;

/* ========================
   CRITERIA LOGIN (FROM criteria_admins TABLE)
======================== */
if ($role === "criteria") {

    $stmt = $pdo->prepare("
        SELECT id, email, password, criteria_id
        FROM criteria_admins
        WHERE email = ?
    ");

    $stmt->execute([$email]);
    $criteriaUser = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$criteriaUser) {
        $_SESSION['error'] = "Criteria user not found";
        header("Location: index.php");
        exit;
    }

    if (!password_verify($password, $criteriaUser['password'])) {
        $_SESSION['error'] = "Wrong password";
        header("Location: index.php");
        exit;
    }

    $_SESSION['user'] = [
        'id' => $criteriaUser['id'],
        'role' => 'criteria',
        'criteria_id' => $criteriaUser['criteria_id']
    ];

    header("Location: dashboards/criteria.php");
    exit;
}

/* ========================
   NORMAL LOGIN
======================== */

$sql = "SELECT * FROM users WHERE email = ? AND role = ?";
$params = [$email, $role];

if ($role === 'department_admin') {
    $sql .= " AND department_id = ?";
    $params[] = $department_id;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    $_SESSION['error'] = "User not found";
    header("Location: index.php");
    exit;
}

if (!password_verify($password, $user['password'])) {
    $_SESSION['error'] = "Wrong password";
    header("Location: index.php");
    exit;
}

$_SESSION['user'] = [
    'id' => $user['id'],
    'role' => $user['role'],
    'department_id' => $user['department_id'] ?? null
];

if ($role === 'institution_admin') {
    header("Location: dashboards/institution_admin.php");
    exit;
}

if ($role === 'management') {
    header("Location: dashboards/management.php");
    exit;
}

if ($role === 'department_admin') {
    header("Location: dashboards/department.php");
    exit;
}

header("Location: index.php");
exit;