<?php
session_start();
require '../includes/db.php';
require '../includes/auth.php';
require '../includes/roles.php';

if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['institution_admin', 'management'])) {
    header("Location: ../index.php");
    exit;
}

$departments = $pdo->query("SELECT * FROM departments ORDER BY name ASC")->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
<title>Departments</title>

<style>
body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #f4f7fb;
    margin: 0;
    padding: 30px;
}

h2 {
    margin-bottom: 20px;
}

.table-box {
    background: #fff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: #1f4e6e;
    color: #fff;
    text-align: left;
    padding: 12px;
}

td {
    padding: 12px;
    border-bottom: 1px solid #eee;
}

tr:nth-child(even) {
    background: #f9fcff;
}

a.btn {
    padding: 6px 14px;
    background: #0d6efd;
    color: #fff;
    text-decoration: none;
    border-radius: 6px;
    font-size: 14px;
}

.expired {
    color: red;
    font-weight: bold;
}

.active {
    color: green;
    font-weight: bold;
}

.top-bar {
    display: flex;
    justify-content: space-between;
    margin-bottom: 20px;
}
</style>
</head>

<body>

<div class="top-bar">
    <h2>Departments – Upload Control</h2>
    <?php
$dashboardLink = '../index.php';

if ($_SESSION['user']['role'] === 'institution_admin') {
    $dashboardLink = '../dashboards/institution_admin.php';
} elseif ($_SESSION['user']['role'] === 'management') {
    $dashboardLink = '../dashboards/management.php';
}
?>

<a href="<?= $dashboardLink ?>" class="btn">Back to Dashboard</a>

</div>

<div class="table-box">
<table>
<tr>
    <th>Department</th>
    <th>Upload Days</th>
    <th>Expiry Date</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php foreach ($departments as $d): 
    $expired = $d['expiry_date'] && strtotime($d['expiry_date']) < time();
?>
<tr>
    <td><?= htmlspecialchars($d['name']) ?></td>
    <td><?= $d['upload_days'] ?? '-' ?></td>
    <td><?= $d['expiry_date'] ?? '-' ?></td>
    <td class="<?= $expired ? 'expired' : 'active' ?>">
        <?= $expired ? 'Expired' : 'Active' ?>
    </td>
    <td>
        <a class="btn" href="set-expiry.php?id=<?= $d['id'] ?>">Set Days</a>
    </td>
</tr>
<?php endforeach; ?>

</table>
</div>

</body>
</html>
