<?php
session_start();
require '../includes/db.php';
require '../includes/auth.php';
require '../includes/roles.php';

if (
    $_SESSION['user']['role'] !== 'institution_admin' &&
    $_SESSION['user']['role'] !== 'management'
) {
    header("Location: ../index.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: manage.php");
    exit;
}

/* Fetch user */
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: manage.php");
    exit;
}

/* Departments */
$departments = $pdo->query("SELECT id, name FROM departments")->fetchAll();

/* Update */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $role = $_POST['role'];
    $department_id = $_POST['department_id'] ?: null;

    if (!empty($_POST['password'])) {

    $plainPassword = $_POST['password']; // 👈 store plain password
    $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);

    $pdo->prepare("
        UPDATE users
        SET email = ?, 
            role = ?, 
            department_id = ?, 
            password = ?, 
            last_plain_password = ?
        WHERE id = ?
    ")->execute([
        $email,
        $role,
        $department_id,
        $hashedPassword,
        $plainPassword,
        $id
    ]);
}
 else {
        $pdo->prepare("
            UPDATE users
            SET email=?, role=?, department_id=?
            WHERE id=?
        ")->execute([$email, $role, $department_id, $id]);
    }

    header("Location: manage.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit User</title>

<style>
body {
    margin: 0;
    font-family: "Segoe UI", Arial, sans-serif;
    background: linear-gradient(135deg, #edf2f7, #dbeafe);
}

/* ===== Header ===== */
.header {
    background: #ffffff;
    padding: 18px 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.header h1 {
    margin: 0;
    font-size: 22px;
    color: #1e4f6e;
}

.back-link {
    text-decoration: none;
    color: #1e4f6e;
    font-weight: 600;
}

/* ===== Form Card ===== */
.container {
    max-width: 700px;
    margin: 40px auto;
}

.card {
    background: #ffffff;
    padding: 30px;
    border-radius: 14px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.15);
}

.form-group {
    margin-bottom: 18px;
}

label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
    color: #333;
}

input, select {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #cbd5e1;
    font-size: 14px;
}

input:focus, select:focus {
    outline: none;
    border-color: #2563eb;
}

/* ===== Button ===== */
button {
    margin-top: 20px;
    padding: 12px 24px;
    background: #2563eb;
    border: none;
    color: #fff;
    font-size: 15px;
    border-radius: 10px;
    cursor: pointer;
}

button:hover {
    background: #1d4ed8;
}
</style>
</head>

<body>

<div class="header">
    <h1>Edit User</h1>
    <a class="back-link" href="manage.php">← Back</a>
</div>

<div class="container">
    <div class="card">

        <form method="post">
            <div class="form-group">
                <label>Email</label>
                <input type="text" value="<?= htmlspecialchars($user['email']) ?>" disabled>
            </div>

            <div class="form-group">
                <label>Role</label>
                <select name="role">
                    <?php foreach($roles as $r): ?>
                        <option value="<?= $r ?>" <?= $user['role']===$r?'selected':'' ?>>
                            <?= ucfirst(str_replace('_',' ', $r)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Department (only for department admin)</label>
                <select name="department_id">
                    <option value="">-- None --</option>
                    <?php foreach($departments as $d): ?>
                        <option value="<?= $d['id'] ?>" <?= $user['department_id']==$d['id']?'selected':'' ?>>
                            <?= htmlspecialchars($d['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>New Password (leave blank to keep existing)</label>
                <input type="password" name="password">
            </div>

            <button type="submit">Save Changes</button>
        </form>

    </div>
</div>

</body>
</html>
