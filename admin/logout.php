<?php
require_once __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf()) {
    destroyAdminSession();
    header('Location: login.php');
    exit;
}

if (!empty($_SESSION['jewj_admin_id'])) {
    header('Location: index.php');
    exit;
}

header('Location: login.php');
exit;
