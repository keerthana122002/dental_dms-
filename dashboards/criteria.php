<?php
session_start();
require '../includes/db.php';
require '../includes/auth.php';
require '../includes/roles.php';

requireRole('criteria');


$criteriaId = $_SESSION['user']['criteria_id'];   // MOVE HERE
/* Criteria Expiry Info */
$stmt = $pdo->prepare("SELECT upload_days, expiry_date FROM criteria_admins WHERE id = ?");
$stmt->execute([$criteriaId]);
$criteriaData = $stmt->fetch();

$expiryDate = $criteriaData['expiry_date'] ?? null;

/* Check expiry */
$isExpired = false;

if (!$expiryDate) {
    $isExpired = true; // ❌ Not set
} elseif (date('Y-m-d') > $expiryDate) {
    $isExpired = true; // ❌ Expired
}

/* Root Documents */
$docs = $pdo->prepare("
    SELECT * FROM documents
    WHERE criteria_id = ?
    AND directory_id IS NULL
    ORDER BY uploaded_at DESC
");
$docs->execute([$criteriaId]);
$dirs = $pdo->prepare("
    SELECT * FROM directories
    WHERE criteria_id = ?
    AND parent_id IS NULL
    ORDER BY id DESC
");
$dirs->execute([$criteriaId]);

/* Total documents */
$stmt = $pdo->prepare("SELECT COUNT(*) FROM documents WHERE criteria_id = ?");
$stmt->execute([$criteriaId]);
$totalDocs = $stmt->fetchColumn();

/* Departments */
$departments = $pdo->query("
    SELECT d.*,
    (SELECT COUNT(*) FROM documents WHERE department_id = d.id) AS doc_count
    FROM departments d
    ORDER BY d.name
")->fetchAll();

/* Search */
$q = $_GET['q'] ?? '';
$filterDept = $_GET['dept'] ?? '';
?>
<?php
function renderFolders($pdo, $criteriaId, $parentId = null, $margin = 0, $isExpired = false) {

    $sql = "
        SELECT * FROM directories
        WHERE criteria_id = ?
        AND parent_id " . ($parentId === null ? "IS NULL" : "= ?") . "
        ORDER BY id DESC
    ";

    $stmt = $pdo->prepare($sql);

    if ($parentId === null) {
        $stmt->execute([$criteriaId]);
    } else {
        $stmt->execute([$criteriaId, $parentId]);
    }

    foreach ($stmt as $dir):
?>
   
    <div class="folder-card" style="margin-left:<?= $margin ?>px">

        <div class="folder-header">
            <h4>📁 <?= htmlspecialchars($dir['name']) ?></h4>

            <div class="folder-actions">

                <a class="btn btn-red"
                   href="../directories/delete.php?id=<?= $dir['id'] ?>"
                   onclick="return confirm('Delete folder?')">Delete</a>
            </div>
        </div>

        <!-- Upload -->
        <form method="post" enctype="multipart/form-data" action="../documents/upload.php">
           <?php if (isset($_SESSION['copied_file'])): ?>
            <a class="btn btn-paste"
           href="../documents/paste_file.php?folder=<?= $dir['id'] ?>">
          Paste Here
           </a>
          <?php endif; ?>
            <input type="hidden" name="from_dashboard" value="criteria">
            <input type="hidden" name="directory_id" value="<?= $dir['id'] ?>">
            <input type="file" name="file" required <?= $isExpired ? 'disabled' : '' ?>>
            <button class="btn btn-success" <?= $isExpired ? 'disabled style="opacity:0.5;cursor:not-allowed;"' : '' ?>>
             Upload
            </button>
        </form>
        
        <!-- Create Sub Folder -->
        <form method="post" action="../directories/create-sub.php" class="subfolder-form">
            <input type="hidden" name="parent_id" value="<?= $dir['id'] ?>">
            <input type="text" name="name" placeholder="Sub folder name" required>
            <button class="btn btn-primary">Create Sub Folder</button>
        </form>

        <?php
        $files = $pdo->prepare("
            SELECT * FROM documents
            WHERE directory_id = ?
            ORDER BY uploaded_at DESC
        ");
        $files->execute([$dir['id']]);

        foreach ($files as $f):
        ?>
            <div class="file-row">
                <span class="file-name"><?= htmlspecialchars($f['original_filename']) ?></span>

                <div class="file-actions">
                    <a class="btn btn-gray" href="../documents/view.php?id=<?= $f['id'] ?>">View</a>
                    <a class="btn btn-blue" href="../documents/print.php?id=<?= $f['id'] ?>">Print</a>
                    <a class="btn btn-blue" href="../documents/share.php?id=<?= $f['id'] ?>">Share</a>
                    <!-- NEW COPY BUTTON -->
                    
                    <a class="btn btn-gray" href="../documents/reupload.php?id=<?= $f['id'] ?>">Reupload</a>
                    <a class="btn btn-red" href="../documents/delete.php?id=<?= $f['id'] ?>">Delete</a>
                </div>
            </div>
        <?php endforeach; ?>

        <?php renderFolders($pdo, $criteriaId, $dir['id'], $margin + 25, $isExpired); ?>
    </div>
<?php
    endforeach;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>criteria Dashboard</title>
    <style>
/* ===============================
   criteria DASHBOARD – INTERNAL CSS
================================ */

body {
    margin: 0;
    background: #f4f7fb;
    font-family: "Inter", "Segoe UI", Arial, sans-serif;
    color: #1f2937;
}

/* HEADER */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 18px 28px;
    background: linear-gradient(135deg, #0f4c75, #1b6ca8);
    color: #fff;
    box-shadow: 0 3px 14px rgba(0,0,0,.15);
}

.header-left {
    display: flex;
    align-items: center;
    gap: 14px;
}

.header-left h2 {
    font-size: 20px;
    font-weight: 600;
}

.header-right .btn {
    background: #ef4444;
    color: #fff;
    padding: 8px 16px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
}

/* TOP CARDS */
.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px,1fr));
    gap: 18px;
    padding: 24px 28px;
}

.card {
    background: #ffffff;
    border-radius: 14px;
    padding: 18px 20px;
    box-shadow: 0 10px 24px rgba(0,0,0,.06);
}

.card h4 {
    font-size: 13px;
    text-transform: uppercase;
    color: #6b7280;
    margin-bottom: 6px;
}

.card p {
    font-size: 26px;
    font-weight: 700;
    color: #0f4c75;
}



/* MOBILE */
@media(max-width:768px){
    .header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }

    .search-bar {
        flex-direction: column;
    }
}
/* ===== Enhanced Dashboard Tools ===== */

.dashboard-tools {
    background: #ffffff;
    padding: 25px 30px;
    margin: 30px 20px;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

/* ===== Search Section ===== */

.search-container {
    display: flex;
    align-items: center;
    gap: 12px;
}

.search-box {
    position: relative;
}

.search-input {
    padding: 12px 40px 12px 15px;
    width: 300px;
    border-radius: 30px;
    border: 1px solid #dcdcdc;
    outline: none;
    font-size: 14px;
    transition: all 0.3s ease;
    background-color: #f9fbfd;
}

.search-input:focus {
    border-color: #1f4e79;
    background-color: #fff;
    box-shadow: 0 0 10px rgba(31, 78, 121, 0.15);
}

.search-icon {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 14px;
    opacity: 0.6;
}

.search-btn {
    background: linear-gradient(135deg, #1f4e79, #163a5c);
    color: #fff;
    border: none;
    padding: 11px 22px;
    border-radius: 30px;
    cursor: pointer;
    font-weight: 500;
    transition: all 0.3s ease;
}

.search-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(31, 78, 121, 0.3);
}

/* ===== View Department Button ===== */

.view-dept-btn {
    background: linear-gradient(135deg, #2d8f3f, #1f6e2f);
    color: #fff;
    padding: 12px 26px;
    border-radius: 30px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
}

.view-dept-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(45, 143, 63, 0.3);
}
/* Clear Button */

.clear-btn {
    background: #e53935;
    color: #fff;
    border: none;
    padding: 11px 22px;
    border-radius: 30px;
    cursor: pointer;
    font-weight: 500;
    transition: all 0.3s ease;
}

.clear-btn:hover {
    background: #c62828;
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(229, 57, 53, 0.3);
}
.directory-wrapper {
    margin: 30px 20px;
}

.root-section {
    background: #ffffff;
    padding: 18px;
    margin-bottom: 20px;
    border-radius: 14px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.05);
}

.folder-card {
    background: linear-gradient(145deg,#f8fbff,#eaf3fb);
    padding: 20px;
    margin-bottom: 20px;
    border-radius: 14px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
    transition: 0.3s;
}

.folder-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.08);
}

.folder-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.folder-actions {
    display: flex;
    gap: 8px;
}

.upload-form,
.subfolder-form {
    margin-top: 12px;
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.file-row {
    margin-top: 12px;
    padding: 12px;
    background: #ffffff;
    border-radius: 10px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.04);
}

.file-name {
    font-weight: 500;
}

.file-actions {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
}

/* Button Styles */

.btn {
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 12px;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: 0.2s;
}

.btn-success { background:#2e7d32; color:white; }
.btn-primary { background:#1f4e79; color:white; }
.btn-blue { background:#2563eb; color:white; }
.btn-gray { background:#6b7280; color:white; }
.btn-red { background:#e53935; color:white; }
.btn-copy { background:#ff9800; color:white; }
.btn-paste { background:#6a1b9a; color:white; }

.btn:hover {
    transform: translateY(-2px);
    opacity: 0.9;
}

.highlight{
    background:#fff3a0 !important;
    border:2px solid #facc15;
}
</style>

</head>
<body>

<!-- HEADER -->
<div class="header">
    <div class="header-left">
        <img src="../assets/images/logo.png" height="40">
        <h2> Criteria Dashboard — Sri Venkateshwaraa Dental College</h2>
    </div>
    <div class="header-right">
        <a class="btn" href="../logout.php">Logout</a>
    </div>
</div>

<!-- TOP CARDS -->
<div class="cards">
    <div class="card">
        <h4>Total Documents</h4>
        <p><?= $totalDocs ?></p>
    </div>
    <div class="card">
        <h4>Your role</h4>
        <p>Criteria</p>
    </div>
    <div class="card">
        <h4>Criteria</h4>
        <p>All Department criterias</p>
    </div>
    <div class="card">
    <h4>Upload Expiry</h4>
    <p>
        <?php if(!$expiryDate): ?>
            Not Configured
        <?php elseif($isExpired): ?>
            Expired (<?= $expiryDate ?>)
        <?php else: ?>
            <?= $expiryDate ?>
        <?php endif; ?>
    </p>
</div>
</div>

<div class="dashboard-tools">

    <div class="search-container">
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Search documents, departments..." class="search-input">
            <span class="search-icon">🔍</span>
        </div>

        <button class="search-btn">Search</button>
        <button type="button" class="clear-btn" onclick="clearSearch()">Clear</button>
    </div>

    <div class="department-btn-container">
        <a href="all_department.php" class="view-dept-btn">
            View All Departments
        </a>
    </div>

</div>
<div class="directory-wrapper">

    <!-- ROOT UPLOAD -->
    <div class="root-section">
        <form method="post" enctype="multipart/form-data" action="../documents/upload.php">
           <input type="file" name="file" required <?= $isExpired ? 'disabled' : '' ?>>
           <button class="btn btn-success" <?= $isExpired ? 'disabled style="opacity:0.5;cursor:not-allowed;"' : '' ?>>
            Upload (Root)
           </button>

        <?php if($isExpired): ?>
        <p style="color:red;">Upload not allowed or expired</p>
         <?php endif; ?>
        </form>
    </div>

    <!-- CREATE ROOT FOLDER -->
    <div class="root-section">
        <form method="post" action="../directories/create.php">
            <input type="text" name="name" placeholder="New folder name" required>
            <button class="btn btn-primary">Create Directory</button>
        </form>
    </div>

    <!-- FOLDERS -->
    <div class="folders-section">
        <h3>Folders</h3>
        <?php renderFolders($pdo, $criteriaId, null, 0, $isExpired); ?>
    </div>

</div>
<!-- ROOT FILES -->
<div class="root-section">
    <h3>Files (Root)</h3>

    <?php if($docs->rowCount() == 0): ?>
        <p>No files uploaded.</p>
    <?php endif; ?>

    <?php foreach($docs as $d): ?>
        <div class="file-row">
            <span class="file-name"><?= htmlspecialchars($d['original_filename']) ?></span>

            <div class="file-actions">
                <a class="btn btn-gray" href="../documents/view.php?id=<?= $d['id'] ?>">View</a>
                <a class="btn btn-blue" href="../documents/print.php?id=<?= $d['id'] ?>">Print</a>
                <a class="btn btn-blue" href="../documents/share.php?id=<?= $d['id'] ?>">Share</a>
                <div class="file-actions">
               
                <a class="btn btn-gray" href="../documents/reupload.php?id=<?= $d['id'] ?>">Reupload</a>
                <a class="btn btn-red" href="../documents/delete.php?id=<?= $d['id'] ?>">Delete</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<script>
function clearSearch() {
    const input = document.getElementById("searchInput");
    input.value = "";
    input.focus();
}
let copiedFolder = null;

function copyFolder(id){
    copiedFolder = id;
    alert("Folder copied. Select destination folder and click Paste.");
}

function pasteFolder(targetId){
    if(!copiedFolder){
        alert("No folder copied!");
        return;
    }

    fetch('../directories/paste-folder.php', {
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:'source='+copiedFolder+'&target='+targetId
    }).then(() => location.reload());
}
</script>

<script>
let selectedFileId = null;

/* Select file when clicked */
document.querySelectorAll('.file-row').forEach(row => {
    row.addEventListener('click', function() {
        document.querySelectorAll('.file-row').forEach(r => r.style.background='');
        this.style.background = '#d0e8ff';
        selectedFileId = this.querySelector('.btn-gray')?.href?.split('id=')[1];
    });
});

/* Keyboard shortcuts */
document.addEventListener('keydown', function(e) {

    // CTRL + C
    if (e.ctrlKey && e.key === 'c') {
        if (selectedFileId) {
            window.location.href = "../documents/copy_file.php?id=" + selectedFileId;
        }
    }

    // CTRL + V
    if (e.ctrlKey && e.key === 'v') {
        const pasteBtn = document.querySelector('.btn-paste');
        if (pasteBtn) {
            window.location.href = pasteBtn.href;
        }
    }

});

//Search logic
const searchInput = document.getElementById("searchInput");

searchInput.addEventListener("input", runSearch);
document.querySelector(".search-btn").addEventListener("click", runSearch);

function runSearch() {

    const keyword = searchInput.value.toLowerCase();

    /* remove old highlights */
    document.querySelectorAll(".highlight").forEach(el=>{
        el.classList.remove("highlight");
    });

    if(keyword === "") return;

    /* SEARCH FOLDERS + SUBFOLDERS */
    document.querySelectorAll(".folder-header h4").forEach(folder => {

        const text = folder.textContent.toLowerCase();

        if(text.includes(keyword)){

            const card = folder.closest(".folder-card");
            card.classList.add("highlight");

            card.scrollIntoView({
                behavior:"smooth",
                block:"center"
            });
        }

    });

    /* SEARCH FILES */
    document.querySelectorAll(".file-name").forEach(file => {

        const text = file.textContent.toLowerCase();

        if(text.includes(keyword)){

            const row = file.closest(".file-row");
            row.classList.add("highlight");

            row.scrollIntoView({
                behavior:"smooth",
                block:"center"
            });
        }

    });

}
//clear button 

function clearSearch(){

    document.getElementById("searchInput").value="";

    document.querySelectorAll(".highlight").forEach(el=>{
        el.classList.remove("highlight");
    });

}
</script>
