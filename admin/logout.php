<?php
/**
 * Admin Logout
 */
require_once __DIR__ . '/../includes/Session.php';
Session::init();
Session::destroy();
header('Location: /admin/login.php');
exit;
?>
