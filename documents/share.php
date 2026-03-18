<?php
require '../includes/db.php';
require '../includes/auth.php';

$id = (int)($_GET['id'] ?? 0);

// generate token
$token = bin2hex(random_bytes(32));

$stmt = $pdo->prepare("UPDATE documents SET share_token = ? WHERE id = ?");
$stmt->execute([$token, $id]);

$shareUrl = "https://dentaldms.srivenkateshwaraa.edu.in/documents/shared.php?token=".$token;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Share Document</title>
    <link rel="stylesheet" href="../assets/css/document.css">
</head>
<body>

<div class="card">
    <h3>Share Link</h3>

    <input
        type="text"
        value="<?= htmlspecialchars($shareUrl) ?>"
        readonly
        onclick="this.select()"
    >

    <p>Copy the link and open it in a new tab.</p>
</div>

</body>
</html>
