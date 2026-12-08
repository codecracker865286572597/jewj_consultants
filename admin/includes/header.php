<?php
requireAdminLogin();
$adminPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$adminTitle = $adminTitle ?? 'Admin Dashboard — JEWJ';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($adminTitle) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="assets/admin.css">
</head>
<body>
  <div class="admin-layout">
    <aside class="admin-sidebar">
      <div class="admin-brand">
        JEWJ ADMIN
        <small>Technical Consultants</small>
      </div>
      <nav class="admin-nav">
        <a href="index.php" class="<?= $adminPage === 'index.php' ? 'active' : '' ?>">Dashboard</a>
        <a href="updates.php" class="<?= $adminPage === 'updates.php' ? 'active' : '' ?>">Updates &amp; News</a>
        <a href="photos.php" class="<?= $adminPage === 'photos.php' ? 'active' : '' ?>">Photo Gallery</a>
        <a href="events.php" class="<?= $adminPage === 'events.php' ? 'active' : '' ?>">Event Management</a>
        <a href="schedules.php" class="<?= $adminPage === 'schedules.php' ? 'active' : '' ?>">Recruiter Schedules</a>
        <a href="../index.php" target="_blank">View Public Site &nearr;</a>
        <a href="logout.php" style="color:#fca5a5;">Sign Out</a>
      </nav>
    </aside>

    <main class="admin-main">
      <div class="admin-topbar">
        <div>
          <h1 style="margin:0; font-size:1.5rem;"><?= e($adminHeading ?? 'Dashboard') ?></h1>
          <small style="color:var(--text-muted);">Signed in as <?= e($_SESSION['jewj_admin_name'] ?? 'Admin') ?> (<?= e($_SESSION['jewj_admin_role'] ?? '') ?>)</small>
        </div>
      </div>
