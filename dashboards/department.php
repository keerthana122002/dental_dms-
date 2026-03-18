<?php
session_start();
require '../includes/db.php';
require '../includes/auth.php';
require '../includes/roles.php';

requireRole('department_admin');

$deptId = $_SESSION['user']['department_id'];


/* Department + Expiry Info */
$stmt = $pdo->prepare("SELECT name, upload_days, expiry_date FROM departments WHERE id = ?");
$stmt->execute([$deptId]);
$deptData = $stmt->fetch();

$departmentName = $deptData['name'];
$expiryDate     = $deptData['expiry_date'];
$uploadDays     = $deptData['upload_days'];

/* Check expiry */
$isExpired = false;

if (!$expiryDate) {
    $isExpired = true; // ❌ Not set → block
} elseif (date('Y-m-d') > $expiryDate) {
    $isExpired = true; // ❌ Expired → block
}

/* Documents */
$docs = $pdo->prepare("
    SELECT * FROM documents
    WHERE department_id = ? AND directory_id IS NULL
    ORDER BY uploaded_at DESC
");
$docs->execute([$deptId]);

/* Directories */
$dirs = $pdo->prepare("
    SELECT * FROM directories
    WHERE department_id = ? AND parent_id IS NULL
    ORDER BY id DESC
");
$dirs->execute([$deptId]);
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM documents WHERE department_id = ?");
$countStmt->execute([$deptId]);
$totalDocs = $countStmt->fetchColumn();
?>
<?php
function renderFolders($pdo, $deptId, $parentId = null, $margin = 0, $isExpired = false)  {

    $sql = "
        SELECT * FROM directories
        WHERE department_id = ?
        AND parent_id " . ($parentId === null ? "IS NULL" : "= ?") . "
        ORDER BY id DESC
    ";

    $stmt = $pdo->prepare($sql);

    $parentId === null
        ? $stmt->execute([$deptId])
        : $stmt->execute([$deptId, $parentId]);

    foreach ($stmt as $dir):
?>
    <div class="folder" style="margin-left:<?= $margin ?>px">
        <h4>📁 <?= htmlspecialchars($dir['name']) ?></h4>

        <!-- Upload -->
        <form method="post" enctype="multipart/form-data" action="../documents/upload.php">
            <input type="file" name="file" required <?= $isExpired ? 'disabled' : '' ?>>
            <input type="hidden" name="directory_id" value="<?= $dir['id'] ?>">
           <button class="btn btn-green" <?= $isExpired ? 'disabled style="opacity:0.5;cursor:not-allowed;"' : '' ?>>
           Upload
           </button>
        </form>

        <!-- Create Sub Folder -->
        <form method="post" action="../directories/create-sub.php" style="margin-top:10px;">
            <input type="hidden" name="parent_id" value="<?= $dir['id'] ?>">
            <input type="text" name="name" placeholder="Sub folder name" required>
            <button class="btn btn-blue">Create Sub Folder</button>
            <a class="btn btn-red"
               href="../directories/delete.php?id=<?= $dir['id'] ?>"
               onclick="return confirm('Delete folder?')">Delete</a>
        </form>

        <?php
        // Files
        $files = $pdo->prepare("
            SELECT * FROM documents
            WHERE directory_id = ?
            ORDER BY uploaded_at DESC
        ");
        $files->execute([$dir['id']]);

        foreach ($files as $f):
        ?>
            <div class="file-row">
                <strong><?= htmlspecialchars($f['original_filename']) ?></strong>
                <a class="btn btn-gray" href="../documents/view.php?id=<?= $f['id'] ?>">View</a>
                <a class="btn btn-blue" href="../documents/print.php?id=<?= $f['id'] ?>">Print</a>
                <a class="btn btn-blue" href="../documents/share.php?id=<?= $f['id'] ?>">Share</a>
                <a class="btn btn-gray" href="../documents/reupload.php?id=<?= $f['id'] ?>">Reupload</a>
                <a class="btn btn-red" href="../documents/delete.php?id=<?= $f['id'] ?>">Delete</a>
            </div>
        <?php endforeach; ?>

        <?php
        // 🔁 Recursive call (subfolders inside subfolders)
       renderFolders($pdo, $deptId, $dir['id'], $margin + 30, $isExpired);
        ?>
    </div>
<?php
    endforeach;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Department Dashboard</title>
<style>
/* =============================
   GLOBAL STYLES
============================= */

*{
    box-sizing: border-box;
}

body{
    margin:0;
    font-family: 'Segoe UI', Roboto, sans-serif;
    background:#f1f4f9;
    color:#2c3e50;
}

/* =========================
   HEADER (Premium Style)
========================= */

.header{
    background: linear-gradient(90deg,#ffffff,#f8fafc);
    padding: 18px 60px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-bottom:1px solid #e5e9f2;
}

.header-left{
    display:flex;
    align-items:center;
    gap:20px;
}

.header img{
    height:55px;
}

.header h2{
    margin:0;
    font-size:22px;
    font-weight:600;
    color:#1e293b;
    letter-spacing:.3px;
}

/* Logout Button */
.logout{
    background:#1e293b;
    color:#fff;
    padding:10px 20px;
    border-radius:10px;
    font-size:14px;
    text-decoration:none;
    transition:all .3s ease;
    font-weight:500;
}

.logout:hover{
    background:#0f172a;
    transform:translateY(-2px);
}

/* =========================
   DASHBOARD TOP AREA
========================= */

.container{
    padding: 50px 70px;
    background:#f1f5f9;
}

/* Cards Row */
.cards{
    display:flex;
    gap:35px;
}

/* Individual Card */
.card{
    background:#ffffff;
    padding:30px 35px;
    border-radius:18px;
    min-width:280px;
    box-shadow:0 10px 30px rgba(0,0,0,0.05);
    transition:all .3s ease;
    border:1px solid #eef2f7;
}

.card:hover{
    transform:translateY(-6px);
    box-shadow:0 15px 40px rgba(0,0,0,0.08);
}

/* Card Label */
.card strong{
    font-size:14px;
    color:#64748b;
    font-weight:500;
    letter-spacing:.5px;
    text-transform:uppercase;
}

/* Big Number */
.card h3{
    margin:15px 0 0;
    font-size:32px;
    font-weight:700;
    color:#0f172a;
}

/* Role highlight */
.card:nth-child(2) h3{
    font-size:24px;
    font-weight:600;
    color:#2563eb;
}
/* =========================
   MAIN DASHBOARD LAYOUT FIX
========================= */

.container{
    padding:40px 60px;
    background:#f1f5f9;
}

/* Cards Wrapper */
.cards{
    display:flex;
    gap:30px;
    margin-bottom:40px;   /* This prevents overlapping */
    flex-wrap:wrap;
}

/* Individual Card */
.card{
    background:#ffffff;
    padding:25px 30px;
    border-radius:16px;
    min-width:260px;
    flex:0 0 auto;
    box-shadow:0 6px 20px rgba(0,0,0,0.05);
    border:1px solid #eef2f7;
}

/* Section spacing fix */
.section{
    background:#ffffff;
    padding:25px 30px;
    border-radius:16px;
    margin-bottom:35px;
    box-shadow:0 6px 20px rgba(0,0,0,0.04);
}

/* Make sure nothing floats or overlaps */
.cards,
.section{
    position:relative;
    z-index:1;
}


/* =============================
   SECTION BOX
============================= */

.section{
    background:#ffffff;
    padding:30px;
    border-radius:16px;
    margin-bottom:35px;
    box-shadow:0 8px 25px rgba(0,0,0,0.04);
}

.section h3{
    margin-top:0;
    font-weight:600;
    margin-bottom:20px;
}

/* =============================
   INPUTS
============================= */

input[type=file],
input[type=text]{
    padding:10px 12px;
    border:1px solid #dce3ec;
    border-radius:8px;
    font-size:14px;
    outline:none;
    transition:.3s ease;
}

input[type=text]:focus{
    border-color:#2563eb;
}

/* =============================
   BUTTONS
============================= */

.btn{
    padding:9px 16px;
    border-radius:8px;
    border:none;
    cursor:pointer;
    font-size:13px;
    font-weight:500;
    text-decoration:none;
    display:inline-block;
    transition:.25s ease;
}

.btn-green{
    background:#16a34a;
    color:#fff;
}
.btn-green:hover{
    background:#15803d;
}

.btn-blue{
    background:#2563eb;
    color:#fff;
}
.btn-blue:hover{
    background:#1d4ed8;
}

.btn-red{
    background:#dc2626;
    color:#fff;
}
.btn-red:hover{
    background:#b91c1c;
}

.btn-gray{
    background:#e2e8f0;
    color:#334155;
}
.btn-gray:hover{
    background:#cbd5e1;
}

/* =============================
   FOLDER TREE DESIGN
============================= */

.folder{
    position: relative;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 22px;
    margin-bottom: 20px;
    transition: .3s ease;
}

.folder:hover{
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
    border-color: #cbd5e1;
}

/* Tree vertical connector */
.folder::before{
    content: "";
    position: absolute;
    left: -18px;
    top: 0;
    width: 2px;
    height: 100%;
    background: #e2e8f0;
}

/* Remove line for root level */
.folder:first-child::before{
    display: none;
}

/* Folder Title */
.folder h4{
    margin: 0 0 18px;
    font-size: 16px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
    color: #1e293b;
}

/* Subfolder indentation cleaner */
.folder .folder{
    margin-top: 18px;
    margin-left: 40px !important;
    background: #f8fafc;
}

/* =============================
   FILE ROW IMPROVED
============================= */

.file-row{
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #f1f5f9;
    padding: 14px 18px;
    border-radius: 10px;
    margin-top: 12px;
    border: 1px solid #e2e8f0;
}

.file-row strong{
    font-size: 14px;
    font-weight: 500;
    color: #334155;
}

/* Button group spacing */
.file-row .btn{
    margin-left: 6px;
}

/* Better form spacing inside folders */
.folder form{
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: wrap;
    margin-bottom: 10px;
}

/* Inputs inside folders */
.folder input[type="text"]{
    min-width: 200px;
}
/* Search container */

.search-container{
    display:flex;
    align-items:center;
    gap:12px;
}

/* Search input */

.search-box{
    position:relative;
}

.search-input{
    padding:12px 40px 12px 16px;
    width:320px;
    border-radius:30px;
    border:1px solid #cbd5e1;
    outline:none;
    font-size:14px;
}

.search-input:focus{
    border-color:#1f4e79;
}

/* Search icon */

.search-icon{
    position:absolute;
    right:14px;
    top:50%;
    transform:translateY(-50%);
    font-size:14px;
    opacity:0.6;
}

/* Buttons */

.search-btn{
    background:#1f4e79;
    color:white;
    border:none;
    padding:10px 22px;
    border-radius:25px;
    cursor:pointer;
    font-weight:500;
}

.search-btn:hover{
    background:#163a5c;
}

.clear-btn{
    background:#e53935;
    color:white;
    border:none;
    padding:10px 22px;
    border-radius:25px;
    cursor:pointer;
}

.clear-btn:hover{
    background:#c62828;
}

/* Department button */

.view-dept-btn{
    background:#2e7d32;
    color:white;
    padding:12px 28px;
    border-radius:30px;
    text-decoration:none;
    font-weight:500;
}

.view-dept-btn:hover{
    background:#1f6e2f;
}
/* =============================
   RESPONSIVE
============================= */

@media(max-width:992px){

    .container{
        padding:30px;
    }

    .cards{
        flex-direction:column;
    }

    .card{
        width:100%;
    }

    .file-row{
        flex-direction:column;
        align-items:flex-start;
    }
}
.highlight{
    background:#fff3a0;
    border-radius:4px;
    padding:2px 4px;
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <div class="header-left">
        <img src="../assets/images/logo.png">
        <h2><?= htmlspecialchars($departmentName) ?></h2>
    </div>
    <a href="../logout.php" class="logout">Logout</a>
</div>

<div class="container">

<!-- CARDS -->
<div class="cards">
    <div class="card">
    <strong>Upload Expiry</strong>
    <h3>
        <?= $expiryDate ? $expiryDate : 'Not Set' ?>
    </h3>
</div>
    <div class="card">
        <strong>Total Documents</strong>
        <h3><?= $totalDocs ?></h3>
    </div>
    <div class="card">
        <strong>Your Role</strong>
        <h3>department_admin</h3>
    </div>
</div>
 <div class="search-container">

        <div class="search-box">
            <input 
                type="text" 
                id="searchInput" 
                placeholder="Search documents, departments..." 
                class="search-input"
            >
            <span class="search-icon">🔎</span>
        </div>

        <button class="search-btn">Search</button>

        <button type="button" class="clear-btn" onclick="clearSearch()">
            Clear
        </button>

    </div>
<br><br>
<!-- ROOT UPLOAD -->
<div class="section">
    <form method="post" enctype="multipart/form-data" action="../documents/upload.php">
        <input type="hidden" name="from_dashboard" value="department">
        <input type="file" name="file" required <?= $isExpired ? 'disabled' : '' ?>>
       <button class="btn btn-green" <?= $isExpired ? 'disabled style="opacity:0.5;cursor:not-allowed;"' : '' ?>>
        Upload (Root)
       </button>

<?php if($isExpired): ?>
    <p style="color:red;">Upload period expired</p>
<?php endif; ?>
    </form>
</div>

<!-- CREATE DIRECTORY -->
<div class="section">
    <form method="post" action="../directories/create.php">
    <input type="text" name="name" placeholder="New folder name" required>
    <button class="btn btn-blue">Create Directory</button>
</form>

</div>
<!-- DIRECTORIES -->
<div class="section">
    <h3>Folders</h3>
    <?php renderFolders($pdo, $deptId, null, 0, $isExpired); ?>
</div>

<!-- ROOT FILES -->
<div class="section">
    <h3>Files (Root)</h3>

    <?php if($docs->rowCount() == 0): ?>
        <p>No files uploaded.</p>
    <?php endif; ?>

    <?php foreach($docs as $d): ?>
        <div class="folder">
            <strong><?= htmlspecialchars($d['original_filename']) ?></strong>
            <div class="file-row">
                <a class="btn btn-gray" href="../documents/view.php?id=<?= $d['id'] ?>">View</a>
                <a class="btn btn-blue" href="../documents/print.php?id=<?= $d['id'] ?>">Print</a>
                <a class="btn btn-blue" href="../documents/share.php?id=<?= $d['id'] ?>">Share</a>
                <a class="btn btn-gray" href="../documents/reupload.php?id=<?= $d['id'] ?>">Reupload</a>
                <a class="btn btn-red" href="../documents/delete.php?id=<?= $d['id'] ?>">Delete</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>

</div>
<script>

document.getElementById("searchInput").addEventListener("input", runSearch);
document.querySelector(".search-btn").addEventListener("click", runSearch);

function runSearch(){

    const keyword = document.getElementById("searchInput").value.toLowerCase();

    /* remove previous highlight */
    document.querySelectorAll(".highlight").forEach(el=>{
        el.classList.remove("highlight");
    });

    if(keyword === "") return;

    /* SEARCH FOLDER NAMES */
    document.querySelectorAll(".folder h4").forEach(el=>{
        const text = el.textContent.toLowerCase();
        if(text.includes(keyword)){
            el.classList.add("highlight");
            el.scrollIntoView({behavior:"smooth", block:"center"});
        }
    });

    /* SEARCH FILE NAMES INSIDE FOLDERS */
    document.querySelectorAll(".file-row strong").forEach(el=>{
        const text = el.textContent.toLowerCase();
        if(text.includes(keyword)){
            el.classList.add("highlight");
            el.scrollIntoView({behavior:"smooth", block:"center"});
        }
    });

    /* SEARCH ROOT FILE NAMES */
    document.querySelectorAll(".folder > strong").forEach(el=>{
        const text = el.textContent.toLowerCase();
        if(text.includes(keyword)){
            el.classList.add("highlight");
            el.scrollIntoView({behavior:"smooth", block:"center"});
        }
    });

}

function clearSearch(){
    document.getElementById("searchInput").value="";
    document.querySelectorAll(".highlight").forEach(el=>{
        el.classList.remove("highlight");
    });
}

</script>
</body>
</html>
