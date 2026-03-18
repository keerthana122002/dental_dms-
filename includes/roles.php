<?php
function requireRole($roles)
{
    if (!isset($_SESSION['user'])) {
        header("Location: ../index.php");
        exit;
    }

    $userRole = $_SESSION['user']['role'];

    if (is_array($roles)) {
        if (!in_array($userRole, $roles)) {
            header("Location: ../index.php");
            exit;
        }
    } else {
        if ($userRole !== $roles) {
            header("Location: ../index.php");
            exit;
        }
    }
}