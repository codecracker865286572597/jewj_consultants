<?php
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$pageTitle = $pageTitle ?? 'JEWJ Technical Consultants Limited — Aspiring for Excellency';
$pageDesc  = $pageDesc ?? 'JEWJ Technical Consultants Limited: Dairy & Food Processing Engineering, Plant Installation, Training Clinics, and Recruiter Programs in East Africa.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($pageDesc) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="topbar">
    <div class="container topbar-inner">
      <div class="topbar-left">
        <span>Mwalimu House, 5th Floor – Wing B, Uhuru Rd, Dar es Salaam</span>
        <span class="sep">|</span>
        <span>Reg No. 147784023 • Founded 2009</span>
      </div>
      <div class="topbar-right">
        <a href="tel:+255678211344">+255 678 211 344</a>
        <span class="sep">•</span>
        <a href="mailto:info@jewjconsultants.com">info@jewjconsultants.com</a>
      </div>
    </div>
  </div>

  <header class="site-header">
    <div class="container nav-wrap">
      <a href="index.php" class="brand" aria-label="JEWJ Technical Consultants Home">
        <span class="brand-gear" aria-hidden="true">
          <svg viewBox="0 0 40 40" width="38" height="38" fill="none">
            <path d="M20 4l2.6 4.2 4.8-1.1.7 4.9 4.7 1.5-1.6 4.6 3.5 3.4-3.5 3.4 1.6 4.6-4.7 1.5-.7 4.9-4.8-1.1L20 36l-2.6-4.2-4.8 1.1-.7-4.9-4.7-1.5 1.6-4.6L5.3 20l3.5-3.4-1.6-4.6 4.7-1.5.7-4.9 4.8 1.1L20 4z" fill="#E85A24"/>
            <circle cx="20" cy="20" r="9.5" fill="#FFFFFF"/>
            <circle cx="20" cy="20" r="5.5" fill="#0095D9"/>
          </svg>
        </span>
        <span class="brand-text">
          <strong>JEWJ</strong>
          <small>TECHNICAL CONSULTANTS</small>
        </span>
      </a>

      <button class="nav-toggle" id="navToggle" aria-label="Toggle Menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>

      <nav class="main-nav" id="mainNav">
        <a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">Home</a>
        <a href="about.php" class="<?= $currentPage === 'about.php' ? 'active' : '' ?>">About &amp; Projects</a>
        <a href="schedule.php" class="<?= $currentPage === 'schedule.php' ? 'active' : '' ?>">Program Schedule</a>
        <a href="events.php" class="<?= $currentPage === 'events.php' ? 'active' : '' ?>">Events</a>
        <a href="updates.php" class="<?= $currentPage === 'updates.php' ? 'active' : '' ?>">Updates &amp; Gallery</a>
        <a href="contact.php" class="<?= $currentPage === 'contact.php' ? 'active' : '' ?>">Contact</a>
        <a href="admin/login.php" class="nav-admin-btn">Admin Portal</a>
      </nav>
    </div>
  </header>
  <main>
