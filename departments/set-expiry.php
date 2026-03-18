<?php
session_start();
require '../includes/db.php';
require '../includes/auth.php';
require '../includes/roles.php';

requireRole(['institution_admin','management']);

$id = $_GET['id'] ?? null;
if (!$id) die("Invalid department");

$stmt = $pdo->prepare("SELECT * FROM departments WHERE id = ?");
$stmt->execute([$id]);
$dept = $stmt->fetch();

if (!$dept) die("Department not found");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $days = (int)$_POST['days'];
    $expiry = date('Y-m-d', strtotime("+$days days"));

    $update = $pdo->prepare(
        "UPDATE departments SET upload_days = ?, expiry_date = ? WHERE id = ?"
    );
    $update->execute([$days, $expiry, $id]);

    header("Location: list.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Set Upload Expiry</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #f4f7fb;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            background: #ffffff;
            width: 380px;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
        }

        .card h2 {
            margin: 0 0 20px;
            font-size: 18px;
            text-align: center;
            color: #1f2937;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #374151;
        }

        input[type="number"] {
            width: 100%;
            padding: 10px;
            font-size: 14px;
            border-radius: 6px;
            border: 1px solid #d1d5db;
            outline: none;
        }

        input[type="number"]:focus {
            border-color: #2563eb;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #16a34a;
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #15803d;
        }

        .back-link {
            text-align: center;
            margin-top: 14px;
        }

        .back-link a {
            text-decoration: none;
            color: #2563eb;
            font-size: 13px;
            font-weight: 500;
        }

        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

   <form method="POST">
    <div class="form-group">
        <label>Upload / Reupload allowed (days)</label>
        <input type="number" name="days" required>
    </div>

    <button type="submit">Save</button>
</form>

        <div class="back-link">
            <a href="../dashboards/institution_admin.php">← Back</a>
        </div>
    </div>

</body>
</html>
