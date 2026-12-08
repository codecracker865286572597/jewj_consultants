<?php
require_once __DIR__ . '/auth.php';

if (!empty($_SESSION['jewj_admin_id'])) {
    header('Location: index.php');
    exit;
}

ensureDefaultAdmin($pdo);

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$pdo) {
        $error = 'Database is not connected. Please import database/schema.sql in phpMyAdmin first.';
    } elseif ($username === '' || $password === '') {
        $error = 'Please enter both username and password.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['jewj_admin_id'] = (int) $admin['id'];
            $_SESSION['jewj_admin_name'] = $admin['full_name'];
            $_SESSION['jewj_admin_role'] = $admin['role'];
            header('Location: index.php');
            exit;
        } else {
            $error = 'Invalid username or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login — JEWJ Technical Consultants</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="assets/admin.css">
</head>
<body class="admin-login-body">
  <div class="login-card">
    <div style="text-align:center; margin-bottom:1.5rem;">
      <span class="badge badge-orange">JEWJ Admin Portal</span>
      <h1 style="font-size:1.55rem; margin:0.6rem 0 0.25rem;">Staff Sign In</h1>
      <p style="color:var(--text-muted); font-size:0.9rem; margin:0;">Manage updates, photos, events &amp; recruiter schedules</p>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" class="form-control" required autofocus>
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%; margin-top:0.5rem;">Sign In to Dashboard</button>
    </form>

    <div style="text-align:center; margin-top:1.1rem;">
      <a href="../index.php" style="color:var(--jewj-blue-dark); font-size:0.88rem; font-weight:600;">&larr; Back to Public Website</a>
    </div>
  </div>
  <script src="../assets/js/main.js"></script>
</body>
</html>
