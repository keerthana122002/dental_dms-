<?php
session_start();
require '../includes/db.php';
require '../includes/auth.php';
require '../includes/roles.php';

requireRole(['institution_admin','management']);
?>

<!DOCTYPE html>
<html>
<head>

<title>All Criteria</title>

<style>

body{
font-family:Segoe UI, Arial;
background:#f4f7fb;
margin:0;
}

/* HEADER */

.header{
display:flex;
justify-content:space-between;
align-items:center;
padding:15px 30px;
background:#fff;
border-bottom:1px solid #eee;
}

.header-left{
display:flex;
align-items:center;
gap:15px;
}

.header-right{
display:flex;
gap:10px;
}

.btn{
padding:7px 14px;
background:#1f4e79;
color:#fff;
border-radius:6px;
text-decoration:none;
font-size:13px;
}

/* CONTAINER */

.container{
max-width:1200px;
margin:auto;
padding:30px;
}

/* SEARCH BAR */

.search-container{
display:flex;
align-items:center;
gap:10px;
margin-bottom:25px;
}

.search-input{
padding:12px 18px;
width:320px;
border-radius:30px;
border:1px solid #cbd5e1;
outline:none;
font-size:14px;
}

.search-btn{
background:#1f4e79;
color:white;
border:none;
padding:10px 20px;
border-radius:25px;
cursor:pointer;
}

.clear-btn{
background:#e53935;
color:white;
border:none;
padding:10px 20px;
border-radius:25px;
cursor:pointer;
}

/* CRITERIA CARD */

.criteria-card{
background:#fff;
border-radius:12px;
margin-bottom:25px;
padding:20px;
box-shadow:0 4px 12px rgba(0,0,0,0.08);
}

.criteria-title{
font-size:18px;
font-weight:600;
margin-bottom:15px;
}

/* FOLDER */

.folder{
margin-left:10px;
margin-top:10px;
font-weight:600;
color:#333;
}

/* FILE */

.file-row{
display:flex;
justify-content:space-between;
align-items:center;
padding:8px 0;
border-bottom:1px solid #eee;
margin-left:30px;
font-size:14px;
}

/* ACTION BUTTONS */

.actions .btn{
margin-left:6px;
font-size:12px;
padding:5px 10px;
}

.view{background:#2563eb;}
.print{background:#4b5563;}
.share{background:#059669;}
.delete{background:#dc2626;}

mark{
background:#ffe066;
padding:2px 4px;
border-radius:3px;
}

</style>

</head>

<body>

<div class="header">

<div class="header-left">
<img src="../assets/images/logo.png" height="40">
<h2>Criteria Dashboard — Sri Venkateshwaraa Dental College</h2>
</div>

<div class="header-right">
<a class="btn" href="institution_admin.php">⬅ Back</a>
<a class="btn" href="../logout.php">Logout</a>
</div>

</div>

<div class="container">

<h2>All Criteria</h2>

<div class="search-container">

<input 
type="text"
id="searchInput"
class="search-input"
placeholder="Search documents or folders..."
>

<button class="search-btn">Search</button>

<button class="clear-btn" onclick="clearSearch()">
Clear
</button>

</div>

<?php

for($c=1;$c<=8;$c++):

?>

<div class="criteria-card">

<div class="criteria-title">
📊 Criteria <?= $c ?>
</div>

<?php

/* GET FOLDERS */

$folders = $pdo->prepare("
SELECT * FROM directories
WHERE criteria_id=? AND parent_id IS NULL
ORDER BY name
");

$folders->execute([$c]);

if($folders->rowCount()==0){
echo "<p style='color:#888;'>No folders yet</p>";
}

/* LOOP FOLDERS */

foreach($folders as $folder):

?>

<div class="folder">
📁 <?= htmlspecialchars($folder['name']) ?>

<?php if(isset($_SESSION['copied_file'])): ?>
<a href="../documents/paste_file.php?folder=<?= $folder['id'] ?>"
style="margin-left:10px;font-size:13px;background:#6a1b9a;color:white;padding:4px 10px;border-radius:6px;text-decoration:none;">
📋 Paste Here
</a>
<?php endif; ?>

</div>
<?php

$docs = $pdo->prepare("
SELECT * FROM documents
WHERE directory_id=?
ORDER BY uploaded_at DESC
");

$docs->execute([$folder['id']]);

foreach($docs as $file):

?>

<div class="file-row">

<span>📄 <?= htmlspecialchars($file['original_filename']) ?></span>

<div class="actions">

<a class="btn view" href="../documents/view.php?id=<?= $file['id'] ?>">View</a>

<a class="btn print" href="../documents/print.php?id=<?= $file['id'] ?>">Print</a>
<a href="../documents/copy_file.php?id=<?= $file['id'] ?>&type=file"
style="background:#9333ea;color:#fff;padding:5px 10px;border-radius:5px;">
Copy
</a>

<a class="btn share" href="../documents/share.php?id=<?= $file['id'] ?>">Share</a>

<a class="btn delete" href="../documents/delete.php?id=<?= $file['id'] ?>">Delete</a>

</div>

</div>

<?php endforeach; ?>

<?php endforeach; ?>

<?php
/* ROOT FILES */

$rootDocs = $pdo->prepare("
SELECT * FROM documents
WHERE criteria_id=? AND directory_id IS NULL
ORDER BY uploaded_at DESC
");

$rootDocs->execute([$c]);

if($rootDocs->rowCount()>0):
?>

<div class="folder" style="margin-top:15px;">
📄 Root Files

<?php if(isset($_SESSION['copied_file'])): ?>
<a href="../documents/paste_file.php?folder=0"
style="margin-left:10px;font-size:13px;background:#6a1b9a;color:white;padding:4px 10px;border-radius:6px;text-decoration:none;">
📋 Paste Here
</a>
<?php endif; ?>

</div>
<?php foreach($rootDocs as $file): ?>

<div class="file-row">

<span>📄 <?= htmlspecialchars($file['original_filename']) ?></span>

<div class="actions">

<a class="btn view" href="../documents/view.php?id=<?= $file['id'] ?>">View</a>

<a class="btn print" href="../documents/print.php?id=<?= $file['id'] ?>">Print</a>
<a href="../documents/copy_file.php?id=<?= $file['id'] ?>&type=file"
style="background:#9333ea;color:#fff;padding:5px 10px;border-radius:5px;">
Copy
</a>

<a class="btn share" href="../documents/share.php?id=<?= $file['id'] ?>">Share</a>

<a class="btn delete" href="../documents/delete.php?id=<?= $file['id'] ?>">Delete</a>

</div>

</div>

<?php endforeach; ?>

<?php endif; ?>

</div>

<?php endfor; ?>

</div>


<script>


const searchInput = document.getElementById("searchInput");

searchInput.addEventListener("keyup", function(){

let keyword = searchInput.value.trim();

let rows = document.querySelectorAll(".file-row span, .folder");

rows.forEach(function(row){

let text = row.textContent;

row.innerHTML = text; // reset old highlight

if(keyword !== ""){

let regex = new RegExp("(" + keyword + ")", "gi");

row.innerHTML = text.replace(regex, "<mark>$1</mark>");

}

});

});


function clearSearch(){

document.getElementById("searchInput").value="";

let rows = document.querySelectorAll(".file-row span, .folder");

rows.forEach(function(row){

row.innerHTML = row.textContent;

});

}

</script>


</body>
</html>

