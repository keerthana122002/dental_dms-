<?php
require '../includes/db.php';

$q = $_GET['q'] ?? '';

$stmt = $pdo->prepare("
SELECT * FROM documents WHERE original_filename LIKE ?
");

$stmt->execute(["%$q%"]);

$results = $stmt->fetchAll();

function highlight($text,$q){
    if($q=='') return $text;
    return preg_replace("/($q)/i","<mark>$1</mark>",$text);
}

?>

<h2>Search Results for "<?php echo htmlspecialchars($q); ?>"</h2>

<?php foreach($results as $row): ?>

<div class="result-item">

<?php echo highlight($row['original_filename'],$q); ?>

</div>

<?php endforeach; ?>