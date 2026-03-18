<?php
require '../includes/db.php';

$from = $_GET['from'];
$to = $_GET['to'];

$stmt = $pdo->prepare("
SELECT * FROM documents
WHERE uploaded_at BETWEEN ? AND ?
");
$stmt->execute([$from,$to]);
