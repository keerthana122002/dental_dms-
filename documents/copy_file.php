<?php
session_start();

$id = (int)($_GET['id'] ?? 0);

if (!$id) {
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}

/* Store copied file ID in session */
$_SESSION['copied_file'] = $id;

/* Redirect back */
header("Location: " . $_SERVER['HTTP_REFERER']);
exit;