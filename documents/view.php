<?php
require '../includes/db.php';
require '../includes/auth.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM documents WHERE id = ?");
$stmt->execute([$id]);
$file = $stmt->fetch();

if (!$file) die("File not found");

/* Try folder path first */
$folder = $file['department_id'] ?? $file['criteria_id'] ?? '';
$pathWithFolder = __DIR__ . "/../uploads/$folder/" . $file['stored_filename'];

/* Try direct path */
$pathDirect = __DIR__ . "/../uploads/" . $file['stored_filename'];

/* Detect correct path */
if (file_exists($pathWithFolder)) {
    $path = $pathWithFolder;
    $publicUrl = "https://dentaldms.srivenkateshwaraa.edu.in/uploads/$folder/" . $file['stored_filename'];
} elseif (file_exists($pathDirect)) {
    $path = $pathDirect;
    $publicUrl = "https://dentaldms.srivenkateshwaraa.edu.in/uploads/" . $file['stored_filename'];
} else {
    die("File missing on server");
}

$extension = strtolower(pathinfo($file['original_filename'], PATHINFO_EXTENSION));

/* Office Files → Google Viewer */
if (in_array($extension, ['doc','docx','xls','xlsx','ppt','pptx'])) {

    $officeViewer = "https://view.officeapps.live.com/op/view.aspx?src=" . urlencode($publicUrl);

    header("Location: $officeViewer");
    exit;
}

/* PDF & Images → Open Direct */
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $path);
finfo_close($finfo);

header('Content-Type: ' . $mime);
header('Content-Disposition: inline');
header('Content-Length: ' . filesize($path));

readfile($path);
exit;