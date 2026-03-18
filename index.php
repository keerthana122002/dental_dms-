<?php
session_start();
require_once __DIR__ . '/includes/db.php';

$departments = $pdo->query("SELECT id, name FROM departments ORDER BY name")->fetchAll();

$error = $_SESSION['error'] ?? null;
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Sri Venkateshwaraa Dental College DMS</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="card-main">

  <!-- LEFT -->
  <div class="left">
    <img src="assets/images/logo.png" class="logo" alt="Logo">

    <h1>Sri Venkateshwaraa Dental College</h1>
    <p class="subtitle">Document Management System</p>

    <p class="tagline">One secure platform — all departments</p>

    <p class="small">
      Securely upload, share and manage departmental documents with
      role-based access, expiry control and print protection.
    </p>

    <div class="login-features">
      <span class="feature-chip">Role-based access</span>
      <span class="feature-chip">Secure sharing</span>
      <span class="feature-chip">Department control</span>
    </div>

    <div class="login-footer">
      Developed by Digital Marketing Department —  
      Sri Venkateshwaraa Group of Institutions, Puducherry
    </div>
  </div>

  <!-- RIGHT -->
  <div class="right">
    <div class="login-card">
      <h3>Quick Login</h3>

      <?php if($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <!-- ROLE BUTTONS -->
      <div class="roles">
        <button type="button" class="role-btn active" data-role="department_admin">
         Department
        </button>

        <button type="button" class="role-btn" data-role="institution_admin">Institution Admin</button>
        <button type="button" class="role-btn" data-role="criteria">Criterias</button>
      </div>

    <form method="POST" action="authenticate.php" onsubmit="return beforeSubmit()">




        <input type="hidden" name="role" id="roleInput" value="department_admin">

        <!-- DEPARTMENT -->
        <div id="departmentBox">
          <label>Select Department</label>
          <select name="department_id" id="departmentSelect">
            <option value="">-- Select Department --</option>
            <?php foreach($departments as $d): ?>
              <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        
        <div id="criteriaBox" style="display:none;">
        <label>Select Criteria</label>

        <select name="criteria_id" id="criteriaSelect">
        <option value="">-- Select Criteria --</option>
        <option value="1">Criteria 1</option>
        <option value="2">Criteria 2</option>
        <option value="3">Criteria 3</option>
        <option value="4">Criteria 4</option>
        <option value="5">Criteria 5</option>
        <option value="6">Criteria 6</option>
        <option value="7">Criteria 7</option>
        <option value="8">Criteria 8</option>
       </select>
     </div>

        <label>Email</label>
        <input type="email" name="email" autocomplete="off" required>

        <label>Password</label>
       <input type="password" name="password" autocomplete="new-password" required>

        <button type="submit" class="green-btn">Login</button>
      </form>

      <p class="help">
        Need help? Contact <b>digital@srivenkateshwara.edu.in</b>
      </p>
    </div>
  </div>

</div>

<script src="assets/js/main.js"></script>
</body>
</html>
