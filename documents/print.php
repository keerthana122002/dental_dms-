<?php
require '../includes/db.php';
require '../includes/auth.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM documents WHERE id = ?");
$stmt->execute([$id]);
$file = $stmt->fetch();

if (!$file) {
    die("Document not found");
}

$folder = $file['department_id'] ?? $file['criteria_id'] ?? '';
$path = __DIR__ . "/../uploads/{$folder}/" . $file['stored_filename'];

if (!file_exists($path)) {
    die("File missing on server");
}

/* detect file type */
$extension = strtolower(pathinfo($file['original_filename'], PATHINFO_EXTENSION));

/* Office files → open in Office viewer */
if (in_array($extension, ['doc','docx','xls','xlsx','ppt','pptx'])) {

    $publicUrl = "https://dentaldms.srivenkateshwaraa.edu.in/uploads/$folder/" . $file['stored_filename'];

    $officeViewer = "https://view.officeapps.live.com/op/view.aspx?src=" . urlencode($publicUrl);

    header("Location: $officeViewer");
    exit;
}

/* PDF & images → print normally */
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $path);
finfo_close($finfo);

header('Content-Type: ' . $mime);
header('Content-Disposition: inline; filename="'.$file['original_filename'].'"');
readfile($path);
exit;