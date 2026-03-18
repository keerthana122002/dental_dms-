<?php
session_start();
require '../includes/db.php';
require '../includes/auth.php';
require '../includes/roles.php';

requireRole('institution_admin');

/* Fetch departments */
$departments = $pdo->query("
    SELECT * FROM departments ORDER BY name
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Institution Admin Dashboard</title>
<style>
      /* RESET */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Segoe UI", Arial, sans-serif;
}

/* BODY */
body {
    background: #f4f7fb;
    color: #222;
}

/* HEADER */
.header {
    background: #ffffff;
    padding: 14px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #e1e6ef;
    position: sticky;
    top: 0;
    z-index: 100;
}

.header-left {
    display: flex;
    align-items: center;
    gap: 15px;
}

.logo {
    height: 45px;
}

.header-text h2 {
    font-size: 18px;
    color: #0b5ed7;
    font-weight: 700;
}

.header-text span {
    font-size: 12px;
    color: #666;
}

/* HEADER RIGHT */
.header-right {
    display: flex;
    align-items: center;
    gap: 15px;
}

.role-badge {
    background: #e7f1ff;
    color: #0b5ed7;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

/* BUTTONS */
.btn {
    padding: 8px 16px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 13px;
    border: none;
    cursor: pointer;
    transition: all 0.2s ease;
}

.logout-btn {
    background: #343a40;
    color: #fff;
}

.logout-btn:hover {
    background: #212529;
}

/* PAGE CONTAINER */
.container {
    max-width: 1200px;
    margin: 30px auto;
    padding: 0 20px;
}

/* DEPARTMENT CARD */
.department-box {
    background: #ffffff;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 22px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.04);
}

/* DEPARTMENT HEADER */
.department-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #edf0f6;
    padding-bottom: 12px;
    margin-bottom: 15px;
}

.department-header h3 {
    font-size: 17px;
    color: #0f172a;
}

/* SET DAYS FORM */
.expiry-form {
    display: flex;
    gap: 10px;
}

.expiry-form input {
    width: 120px;
    padding: 7px 10px;
    border-radius: 6px;
    border: 1px solid #ced4da;
    font-size: 13px;
}

.expiry-form button {
    background: #198754;
    color: #fff;
    padding: 7px 14px;
    border-radius: 6px;
    border: none;
    font-size: 13px;
}

.expiry-form button:hover {
    background: #157347;
}

/* FOLDER */
.folder {
    background: #f8fafc;
    padding: 12px 15px;
    border-radius: 8px;
    margin-bottom: 12px;
    border-left: 4px solid #0b5ed7;
}

/* TABLE */
.table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

.table th {
    background: #f1f5f9;
    text-align: left;
    padding: 10px;
    font-size: 13px;
}

.table td {
    padding: 10px;
    font-size: 13px;
    border-top: 1px solid #e9ecef;
}

/* ACTION BUTTONS */
.actions a {
    display: inline-block;
    padding: 5px 10px;
    margin-right: 5px;
    font-size: 12px;
    border-radius: 5px;
    background: #0d6efd;
    color: #fff;
}

.actions a:hover {
    opacity: 0.85;
}

.actions .delete {
    background: #dc3545;
}

/* MUTED TEXT */
.muted {
    font-size: 13px;
    color: #777;
}

/* RESPONSIVE */
@media(max-width: 768px) {
    .department-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
}
.dashboard-tools{
    background:#ffffff;
    padding:25px 30px;
    margin:30px 20px;
    border-radius:12px;
    box-shadow:0 8px 25px rgba(0,0,0,0.06);
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
}

.search-container{
    display:flex;
    align-items:center;
    gap:12px;
}

.search-box{
    position:relative;
}

.search-input{
    padding:12px 40px 12px 15px;
    width:300px;
    border-radius:30px;
    border:1px solid #dcdcdc;
    font-size:14px;
    background:#f9fbfd;
}

.search-icon{
    position:absolute;
    right:15px;
    top:50%;
    transform:translateY(-50%);
}

.search-btn{
    background:#1f4e79;
    color:#fff;
    border:none;
    padding:11px 22px;
    border-radius:30px;
    cursor:pointer;
}

.clear-btn{
    background:#e53935;
    color:#fff;
    border:none;
    padding:11px 22px;
    border-radius:30px;
    cursor:pointer;
}

.view-dept-btn{
    background:#2d8f3f;
    color:#fff;
    padding:12px 26px;
    border-radius:30px;
    text-decoration:none;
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
        <img src="../assets/images/logo.png" class="logo">
        <div class="header-text">
            <h2>All Departments</h2>
            <span>Sri Venkateshwaraa Dental College</span>
        </div>
    </div>

    <div class="header-right">
        <span class="role-badge">Institution Admin</span>
        <div style="display:flex; gap:12px; align-items:center;">

    <a href="../users/manage.php"
       style="
       display:inline-block;
       padding:10px 18px;
       background:#2563eb;
       color:#ffffff;
       text-decoration:none;
       border-radius:6px;
       font-size:14px;
       font-weight:600;
       box-shadow:0 2px 6px rgba(0,0,0,0.15);
       transition:background 0.2s ease;
       ">
        Manage Users
    </a>

    <a href="../departments/list.php"
       style="
       display:inline-block;
       padding:10px 18px;
       background:#16a34a;
       color:#ffffff;
       text-decoration:none;
       border-radius:6px;
       font-size:14px;
       font-weight:600;
       box-shadow:0 2px 6px rgba(0,0,0,0.15);
       transition:background 0.2s ease;
       ">
        Manage Department Upload Days
    </a>
     <a href="../criteria/list.php" class="btn">Criteria Upload Control</a>
</div>


        <a href="../logout.php" class="btn logout-btn">Logout</a>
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

    <a href="all_criteria.php" class="view-dept-btn">
        View All criteriass
    </a>

</div>

</div>

<!-- DEPARTMENT LOOP -->
<div class="container">

<?php foreach ($departments as $dept): ?>

<div class="department-box">
    <div class="department-header">
        <h3><?= htmlspecialchars($dept['name']) ?></h3>

       </div>
  
    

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
<?php
// ROOT FILES (files not inside any folder)
$rootFiles = $pdo->prepare("
    SELECT d.*, u.name AS uploaded_by_name
    FROM documents d
    LEFT JOIN users u ON u.id = d.uploaded_by
    WHERE d.department_id = ?
    AND d.directory_id IS NULL
");
$rootFiles->execute([$dept['id']]);
?>


<?php foreach ($rootDirs as $dir): ?>
    <div class="folder">
        📁 <strong><?= htmlspecialchars($dir['name']) ?></strong>

        <?php
        // FILES IN ROOT FOLDER
        $files = $pdo->prepare("
            SELECT d.*, u.name AS uploaded_by_name
            FROM documents d
            LEFT JOIN users u ON u.id = d.uploaded_by
            WHERE d.directory_id = ?
        ");
        $files->execute([$dir['id']]);
        ?>
        <?php if(isset($_SESSION['copied_file'])): ?>
         <a href="../documents/paste_file.php?folder=<?= $dir['id'] ?>"
         style="margin-left:10px;font-size:13px;background:#6a1b9a;color:white;padding:4px 10px;border-radius:6px;text-decoration:none;">
        📋 Paste Here
         </a>
         <?php endif; ?>
        <?php if ($files->rowCount()): ?>
            <table class="table">
                <tr>
                    <th>File</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($files as $file): ?>
                <tr>
                    <td><?= htmlspecialchars($file['original_filename']) ?></td>
                    <td class="actions">
                        <a href="../documents/view.php?id=<?= $file['id'] ?>">View</a>
                        <a href="../documents/print.php?id=<?= $file['id'] ?>">Print</a>
                        <a href="../documents/copy_file.php?id=<?= $file['id'] ?>">Copy</a>
                        <a class="btn share" href="../documents/share.php?id=<?= $file['id'] ?>">Share</a>
                        <a class="btn delete" href="../documents/delete.php?id=<?= $file['id'] ?>">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p class="muted">No files</p>
        <?php endif; ?>

        <?php
        // SUB FOLDERS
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
                <?php if(isset($_SESSION['copied_file'])): ?>
                <a href="../documents/paste_file.php?folder=<?= $sub['id'] ?>"
                style="margin-left:10px;font-size:13px;background:#6a1b9a;color:white;padding:4px 10px;border-radius:6px;text-decoration:none;">
                📋 Paste Here
                </a>
               <?php endif; ?>
                <?php if ($subFiles->rowCount()): ?>
                    <table class="table">
                        <?php foreach ($subFiles as $sf): ?>
                        <tr>
                            <td><?= htmlspecialchars($sf['original_filename']) ?></td>
                            <td class="actions">
                                <a href="../documents/view.php?id=<?= $sf['id'] ?>">View</a>
                                <a href="../documents/print.php?id=<?= $sf['id'] ?>">Print</a>
                                <a class="btn share" href="../documents/share.php?id=<?= $sf['id'] ?>">Share</a>
                                <a href="../documents/copy_file.php?id=<?= $sf['id'] ?>">Copy</a>
                                <a class="btn delete" href="../documents/delete.php?id=<?= $sf['id'] ?>">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                <?php else: ?>
                    <p class="muted">No files</p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

    </div>
<?php endforeach; ?>   <!-- closes rootDirs loop -->
<?php if ($rootFiles->rowCount()): ?>
    <div class="folder" style="margin-top:15px;">
        📄 <strong>Root Files</strong>

        <table class="table">
            <tr>
                <th>File</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($rootFiles as $rf): ?>
            <tr>
                <td><?= htmlspecialchars($rf['original_filename']) ?></td>
                <td class="actions">
                    <a href="../documents/view.php?id=<?= $rf['id'] ?>">View</a>
                    <a href="../documents/print.php?id=<?= $rf['id'] ?>">Print</a>
                    <a class="btn share" href="../documents/share.php?id=<?= $rf['id'] ?>">Share</a>
                    <a href="../documents/copy_file.php?id=<?= $rf['id'] ?>">Copy</a>
                    <a class="btn delete" href="../documents/delete.php?id=<?= $rf['id'] ?>">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
<?php endif; ?>
</div> <!-- CLOSE department-box -->

<?php endforeach; ?>   <!-- closes departments loop -->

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

    /* SEARCH DEPARTMENT NAMES */
    document.querySelectorAll(".department-header h3").forEach(el=>{
        const text = el.textContent.toLowerCase();
        if(text.includes(keyword)){
            el.classList.add("highlight");
            el.scrollIntoView({behavior:"smooth", block:"center"});
        }
    });

    /* SEARCH FOLDER NAMES */
    document.querySelectorAll(".folder strong").forEach(el=>{
        const text = el.textContent.toLowerCase();
        if(text.includes(keyword)){
            el.classList.add("highlight");
            el.scrollIntoView({behavior:"smooth", block:"center"});
        }
    });

    /* SEARCH FILE NAMES */
    document.querySelectorAll(".table td").forEach(el=>{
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

</div>
</body>
</html>
