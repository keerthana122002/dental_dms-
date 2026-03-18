<?php
session_start();
require '../includes/db.php';
require '../includes/auth.php';
require '../includes/roles.php';

/* Only institution admin or management */
if (
    $_SESSION['user']['role'] !== 'institution_admin' &&
    $_SESSION['user']['role'] !== 'management'
) {
    header("Location: ../index.php");
    exit;
}

$users = $pdo->query("
    SELECT u.id, u.email, u.role, d.name AS department
    FROM users u
    LEFT JOIN departments d ON u.department_id = d.id
    ORDER BY u.role, u.email
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<title>Manage Users</title>

<style>
/* ===== Base ===== */
body {
    margin: 1;
    font-family: "Segoe UI", Arial, sans-serif;
    background: #f4f7fb; /* light professional background */
    color: #333;
}

/* ===== Header ===== */
.header {
    padding: 18px 30px;
    background: #ffffff;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.header h1 {
    margin: 0;
    font-size: 22px;
    color: #1e4f6e;
}

.back-link {
    text-decoration: none;
    color: #1e4f6e;
    font-weight: 600;
}

/* ===== Container ===== */
.container {
    padding: 30px;
}

/* ===== Table ===== */
.table-wrapper {
    background: #ffffff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

table {
    width: 100%;
    border-collapse: collapse;
}

thead {
    background: #1e4f6e;
    color: #fff;
}

th, td {
    padding: 14px 16px;
    text-align: left;
}

th {
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

tbody tr:nth-child(even) {
    background: #f3f8fb;
}

tbody tr:hover {
    background: #e6f1f8;
}

/* ===== Action Button ===== */
.action a {
    padding: 6px 14px;
    background: #0d6efd;
    color: #fff;
    text-decoration: none;
    border-radius: 6px;
    font-size: 13px;
}

.action a:hover {
    background: #084298;
}
</style>
</head>

<body>

<div class="header">
    <h1>Manage Users</h1>
    <a class="back-link" href="../dashboards/institution_admin.php">← Back</a>
</div>

<div class="container">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Department</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach($users as $u): ?>
                <tr>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td><?= htmlspecialchars($u['role']) ?></td>
                    <td><?= $u['department_name'] ?? '-' ?></td>
                    <td class="action">
                        <a href="edit.php?id=<?= $u['id'] ?>">Edit</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
