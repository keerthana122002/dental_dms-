<?php
session_start();
require '../includes/db.php';
require '../includes/auth.php';
require '../includes/roles.php';

requireRole(['institution_admin','management']);

$criteria = $pdo->query("
SELECT * FROM criteria_admins
ORDER BY id ASC
")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>Criteria Upload Control</title>

<style>

body{
font-family:Segoe UI;
background:#f4f7fb;
padding:30px;
}

.table-box{
background:#fff;
padding:20px;
border-radius:10px;
box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

table{
width:100%;
border-collapse:collapse;
}

th{
background:#1f4e6e;
color:#fff;
padding:12px;
}

td{
padding:12px;
border-bottom:1px solid #eee;
}

.btn{
padding:6px 14px;
background:#0d6efd;
color:#fff;
text-decoration:none;
border-radius:6px;
}

.active{color:green;font-weight:bold;}
.expired{color:red;font-weight:bold;}

</style>
</head>

<body>

<h2>Criteria – Upload Control</h2>

<div class="table-box">

<table>

<tr>
<th>Criteria</th>
<th>Upload Days</th>
<th>Expiry Date</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php foreach($criteria as $c):

$expired = $c['expiry_date'] && strtotime($c['expiry_date']) < time();

?>

<tr>

<td><?= htmlspecialchars($c['criteria_name']) ?></td>

<td><?= $c['upload_days'] ?? '-' ?></td>

<td><?= $c['expiry_date'] ?? '-' ?></td>

<td class="<?= $expired ? 'expired':'active' ?>">
<?= $expired ? 'Expired':'Active' ?>
</td>

<td>
<a class="btn" href="set-expiry.php?id=<?= $c['id'] ?>">Set Days</a>
</td>

</tr>

<?php endforeach; ?>

</table>

</div>

</body>
</html>