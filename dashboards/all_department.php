<?php
require '../includes/db.php';
require '../includes/auth.php';
require '../includes/roles.php';
session_start();
requireRole('criteria');

/* Total documents */
$totalDocs = $pdo->query("SELECT COUNT(*) FROM documents")->fetchColumn();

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

/* FILTER BOX */
.filter-box {
    background: #ffffff;
    margin: 0 28px 24px;
    padding: 20px;
    border-radius: 16px;
    box-shadow: 0 8px 22px rgba(0,0,0,.06);
}

.filter-box h4 {
    margin-bottom: 14px;
    font-size: 16px;
    font-weight: 600;
}

.filter-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 16px;
}

.filter-chips a {
    padding: 6px 14px;
    border-radius: 20px;
    background: #eef2f7;
    color: #374151;
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
}

.filter-chips a.active {
    background: #0f4c75;
    color: #fff;
}

/* SEARCH BAR */
.search-bar {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.search-bar input {
    flex: 1;
    padding: 10px 12px;
    border-radius: 8px;
    border: 1px solid #d1d5db;
    font-size: 14px;
}

.search-bar button {
    background: #0f4c75;
    color: #fff;
    border: none;
    padding: 10px 18px;
    border-radius: 8px;
    cursor: pointer;
}

.search-bar .clear {
    background: #9ca3af;
}

/* DEPARTMENT BLOCK */
.department-block {
    background: #ffffff;
    margin: 24px 28px;
    padding: 22px;
    border-radius: 18px;
    box-shadow: 0 10px 26px rgba(0,0,0,.06);
}

.department-block h3 {
    margin-bottom: 14px;
    color: #0f4c75;
    font-size: 18px;
    font-weight: 700;
}

/* FOLDER */
.folder {
    background: #f8fafc;
    padding: 14px;
    border-radius: 12px;
    margin-bottom: 16px;
    border-left: 4px solid #1b6ca8;
}

/* FILE TABLE */
.files-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

.files-table th {
    background: #0f4c75;
    color: #fff;
    padding: 10px;
    font-size: 13px;
}

.files-table td {
    padding: 10px;
    border-bottom: 1px solid #e5e7eb;
    font-size: 14px;
}

.files-table tr:nth-child(even) {
    background: #f9fafb;
}

/* ACTION LINKS */
.files-table a {
    padding: 5px 10px;
    border-radius: 6px;
    font-size: 13px;
    text-decoration: none;
    margin-right: 4px;
    font-weight: 500;
}

.files-table a[href*="view"] {
    background: #e0f2fe;
    color: #0369a1;
}

.files-table a[href*="print"] {
    background: #dcfce7;
    color: #166534;
}

/* SEPARATOR */
hr {
    border: none;
    height: 1px;
    background: #e5e7eb;
    margin: 28px;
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
        <a href="../dashboards/criteria.php"
   style="background:#1f4e79;color:#fff;padding:8px 16px;
          border-radius:6px;text-decoration:none;
          font-weight:500;margin-right:10px;">
   ← Back
   </a>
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
        <p>All Departments</p>
    </div>
</div>

<!-- FILTER BY DEPARTMENT -->
<div class="filter-box">
    <h4>Filter by Department</h4>

    <div class="filter-chips">
        <a class="<?= $filterDept==''?'active':'' ?>" href="all_department.php">
            All Departments (<?= $totalDocs ?>)
        </a>

        <?php foreach($departments as $d): ?>
            <a class="<?= $filterDept==$d['id']?'active':'' ?>"
               href="all_department.php?dept=<?= $d['id'] ?>">
               <?= $d['short_code'] ?> (<?= $d['doc_count'] ?>)
            </a>
        <?php endforeach; ?>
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
</div>

<hr>

<!-- DEPARTMENT LIST -->
<?php foreach($departments as $dept): ?>
<?php if($filterDept && $filterDept != $dept['id']) continue; ?>

<div class="department-block">
    <h3>🏥 <?= htmlspecialchars($dept['name']) ?></h3>

    <!-- DIRECTORIES -->
    <?php
   
    
    $rootDirs = $pdo->prepare("
    SELECT * FROM directories
    WHERE department_id = ?
    AND parent_id IS NULL
    ORDER BY name
  ");
  $rootDirs->execute([$dept['id']]);

    ?>

    <?php foreach ($rootDirs as $dir): ?>
    <div class="folder">
        📁 <strong><?= htmlspecialchars($dir['name']) ?></strong>

        <?php
        // FILES INSIDE ROOT FOLDER
        $files = $pdo->prepare("
            SELECT d.*, u.name AS uploaded_by_name
            FROM documents d
            LEFT JOIN users u ON u.id = d.uploaded_by
            WHERE d.directory_id = ?
        ");
        $files->execute([$dir['id']]);
        ?>
        <?php if (isset($_SESSION['copied_file'])): ?>
                  <a href="../documents/paste_file.php?folder=<?= $dir['id'] ?>"
       style="margin-left:10px; font-size:13px; background:#6a1b9a; color:white; padding:4px 10px; border-radius:6px; text-decoration:none;">
       Paste Here
                     </a>
                     <?php endif; ?>
        <?php if ($files->rowCount()): ?>
            <table class="files-table">
                <tr>
                    <th>Doc Code</th>
                    <th>Filename</th>
                    <th>Uploaded By</th>
                    <th>Uploaded At</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($files as $f): ?>

                <tr>
                   
                    <td><?= $f['doc_code'] ?></td>
                    <td><?= htmlspecialchars($f['original_filename']) ?></td>
                    <td><?= htmlspecialchars($f['uploaded_by_name']) ?></td>
                    <td><?= $f['uploaded_at'] ?></td>
                    <td>
                        <a href="../documents/view.php?id=<?= $f['id'] ?>">View</a> |
                        <a href="../documents/print.php?id=<?= $f['id'] ?>">Print</a>|
                        <a href="../documents/share.php?id=<?= $f['id'] ?>">Share</a>|
                        <a href="../documents/copy_file.php?id=<?= $f['id'] ?>">Copy</a>|
                        <a class="btn btn-red" href="../documents/delete.php?id=<?= $f['id'] ?>">Delete</a>
                       
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>No files</p>
        <?php endif; ?>

        <?php
        // SUB FOLDERS (ONE LEVEL)
        $subs = $pdo->prepare("
            SELECT * FROM directories
            WHERE parent_id = ?
            ORDER BY name
        ");
        $subs->execute([$dir['id']]);
        ?>

        <?php foreach ($subs as $sub): ?>
            <div style="margin-left:30px; margin-top:12px;">
        
                📂 <strong><?= htmlspecialchars($sub['name']) ?></strong>

                <?php
                $subFiles = $pdo->prepare("
                    SELECT d.*, u.name AS uploaded_by_name
                    FROM documents d
                    LEFT JOIN users u ON u.id = d.uploaded_by
                    WHERE d.directory_id = ?
                ");
                $subFiles->execute([$sub['id']]);
                ?>

                <?php if ($subFiles->rowCount()): ?>
                <?php if (isset($_SESSION['copied_file'])): ?>
                  <a href="../documents/paste_file.php?folder=<?= $dir['id'] ?>"
       style="margin-left:10px; font-size:13px; background:#6a1b9a; color:white; padding:4px 10px; border-radius:6px; text-decoration:none;">
       Paste Here
                     </a>
                     <?php endif; ?>
                    <table class="files-table">
                        <?php foreach ($subFiles as $sf): ?>
                        <tr>
                            <td><?= htmlspecialchars($sf['original_filename']) ?></td>
                            <td>
                                <a href="../documents/view.php?id=<?= $sf['id'] ?>">View</a> |
                                <a href="../documents/print.php?id=<?= $sf['id'] ?>">Print</a>|
                                 <a href="../documents/share.php?id=<?= $sf['id'] ?>">Share</a>|
                                 <a href="../documents/copy_file.php?id=<?= $sf['id'] ?>">Copy</a>|
                                <a class="btn btn-red" href="../documents/delete.php?id=<?= $sf['id'] ?>">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                <?php else: ?>
                    <p>No files</p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

    </div>
<?php endforeach; ?>


    <!-- ROOT FILES -->
    <?php
    
    $rootFiles = $pdo->prepare("
        SELECT d.*, u.name AS uploaded_by_name
        FROM documents d
        LEFT JOIN users u ON u.id = d.uploaded_by
        WHERE d.department_id = ?
        AND d.directory_id IS NULL
        AND (d.doc_code LIKE ? OR d.original_filename LIKE ?)
    ");
    $like = "%$q%";
    $rootFiles->execute([$dept['id'], $like, $like]);
    ?>

    <?php if($rootFiles->rowCount()): ?>
        <h4>📄 Files</h4>
         <?php if (isset($_SESSION['copied_file'])): ?>
                  <a href="../documents/paste_file.php?folder=<?= $dir['id'] ?>"
       style="margin-left:10px; font-size:13px; background:#6a1b9a; color:white; padding:4px 10px; border-radius:6px; text-decoration:none;">
       Paste Here
                     </a>
                     <?php endif; ?>
        <table class="files-table">
            <tr>
                <th>Doc Code</th>
                <th>Filename</th>
                <th>Uploaded By</th>
                <th>Uploaded At</th>
                <th>Actions</th>
            </tr>
            <?php foreach($rootFiles as $f): ?>
            <tr>
                <td><?= $f['doc_code'] ?></td>
                <td><?= htmlspecialchars($f['original_filename']) ?></td>
                <td><?= htmlspecialchars($f['uploaded_by_name']) ?></td>
                <td><?= $f['uploaded_at'] ?></td>
                <td>
                    <a href="../documents/view.php?id=<?= $f['id'] ?>">View</a> |
                    <a href="../documents/print.php?id=<?= $f['id'] ?>">Print</a>|
                     <a href="../documents/share.php?id=<?= $f['id'] ?>">Share</a>|
                     <a href="../documents/copy_file.php?id=<?= $f['id'] ?>">Copy</a>|
                     <a class="btn btn-red" href="../documents/delete.php?id=<?= $f['id'] ?>">Delete</a>
                   
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

</div>

<hr>

<?php endforeach; ?>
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

    /* SEARCH DEPARTMENT TITLES */
    document.querySelectorAll(".department-block h3").forEach(el=>{
        const text = el.textContent.toLowerCase();
        if(text.includes(keyword)){
            el.classList.add("highlight");
            el.scrollIntoView({behavior:"smooth",block:"center"});
        }
    });

    /* SEARCH FOLDER & SUBFOLDER NAMES */
    document.querySelectorAll(".folder strong").forEach(el=>{
        const text = el.textContent.toLowerCase();
        if(text.includes(keyword)){
            el.classList.add("highlight");
            el.scrollIntoView({behavior:"smooth",block:"center"});
        }
    });

    /* SEARCH FILE NAMES */
    document.querySelectorAll(".files-table td").forEach(el=>{
        const text = el.textContent.toLowerCase();
        if(text.includes(keyword)){
            el.classList.add("highlight");
            el.scrollIntoView({behavior:"smooth",block:"center"});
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
