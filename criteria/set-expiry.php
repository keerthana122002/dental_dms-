<?php
session_start();
require '../includes/db.php';
require '../includes/auth.php';
require '../includes/roles.php';

requireRole(['institution_admin','management']);

$id = $_GET['id'] ?? null;

if(!$id){
die("Invalid ID");
}

$stmt = $pdo->prepare("
SELECT * FROM criteria_admins
WHERE id=?
");

$stmt->execute([$id]);

$criteria = $stmt->fetch();

if(!$criteria){
die("Criteria not found");
}

if($_SERVER['REQUEST_METHOD']=='POST'){

$days = (int)$_POST['days'];

$expiry = date('Y-m-d', strtotime("+$days days"));

$pdo->prepare("
UPDATE criteria_admins
SET upload_days=?, expiry_date=?
WHERE id=?
")->execute([$days,$expiry,$id]);

header("Location:list.php");
exit;
}

?>
<!DOCTYPE html>
<html>
<head>
<title>Set Upload Days</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

/* BODY */
body{
background:#f1f5f9;
}

/* NAVBAR */
.navbar{
height:60px;
background:#1e293b;
display:flex;
align-items:center;
justify-content:space-between;
padding:0 25px;
}

/* LOGO FIX */
.logo{
display:flex;
align-items:center;
gap:10px;
color:white;
font-size:16px;
font-weight:600;
}

.logo img{
height:32px;
width:auto;   /* FIXED */
object-fit:contain;
}

/* BACK BUTTON */
.back-btn{
background:#e2e8f0;
color:#1e293b;
padding:6px 14px;
border-radius:6px;
text-decoration:none;
font-size:14px;
transition:0.3s;
}

.back-btn:hover{
background:#cbd5f5;
}

/* CENTER CONTAINER */
.container{
height:calc(100vh - 60px);
display:flex;
justify-content:center;
align-items:center;
}

/* CARD */
.card{
background:white;
padding:35px;
border-radius:12px;
width:360px;
box-shadow:0 10px 25px rgba(0,0,0,0.08);
text-align:center;
}

.card h3{
margin-bottom:20px;
color:#0f172a;
}

/* INPUT */
input{
width:100%;
padding:12px;
margin-top:10px;
border:1px solid #cbd5e1;
border-radius:8px;
outline:none;
font-size:14px;
transition:0.2s;
}

input:focus{
border-color:#2563eb;
box-shadow:0 0 0 2px rgba(37,99,235,0.15);
}

/* BUTTON */
button{
margin-top:20px;
width:100%;
padding:12px;
background:#16a34a;
border:none;
color:white;
border-radius:8px;
cursor:pointer;
font-size:15px;
font-weight:500;
transition:0.2s;
}

button:hover{
background:#15803d;
}

</style>

</head>

<body>

<!-- NAVBAR -->
<div class="navbar">

    <div class="logo">
        <!-- IMPORTANT: use proper logo -->
        <img src="../assets/logo.png">
        Dental DMS
    </div>

    <a href="list.php" class="back-btn">← Back</a>

</div>

<!-- CENTER -->
<div class="container">

<div class="card">

<h3>Set Upload Days</h3>

<form method="POST">

<label>Upload Days</label>

<input type="number" name="days" placeholder="Enter number of days" required>

<button type="submit">Save</button>

</form>

</div>

</div>

</body>
</html>