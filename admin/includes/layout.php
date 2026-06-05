<?php
/**
 * Admin Layout - Shared header/sidebar for all admin pages
 * Include this AFTER Session::init() and Session::requireAdmin()
 */
if(!isset($settings)) {
    require_once __DIR__ . '/../models/Settings.php';
    $settings = new Settings();
}
$adminName = $_SESSION['user_name'] ?? 'Admin';
$pageTitle = $pageTitle ?? 'Admin Panel';

// Unread messages count
$unreadMessages = 0;
$pendingAppts = 0;
try {
    if(!class_exists('Message')) require_once __DIR__ . '/../models/Message.php';
    $unreadMessages = (new Message())->count("status = 'unread'");
} catch(Exception $e) {}
try {
    if(!class_exists('Appointment')) require_once __DIR__ . '/../models/Appointment.php';
    $pendingAppts = (new Appointment())->count("status = 'pending'");
} catch(Exception $e) {}

$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($pageTitle); ?> - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
:root{--primary:#1a365d;--gold:#c9a227}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Segoe UI',sans-serif;background:#f1f5f9}
.sidebar{position:fixed;top:0;left:0;width:250px;height:100vh;background:#0f172a;overflow-y:auto;z-index:1000}
.sidebar-brand{padding:18px 20px;border-bottom:1px solid rgba(255,255,255,0.05);display:flex;align-items:center;gap:10px}
.brand-icon{width:38px;height:38px;background:var(--gold);border-radius:8px;display:flex;align-items:center;justify-content:center;color:white;flex-shrink:0}
.brand-text{color:white;font-size:14px;font-weight:600;line-height:1.3}
.nav-label{padding:10px 20px 4px;font-size:11px;text-transform:uppercase;color:#475569;letter-spacing:1px}
.nav-link{display:flex;align-items:center;padding:10px 20px;color:#94a3b8;text-decoration:none;border-left:3px solid transparent;transition:.2s;font-size:14px}
.nav-link:hover,.nav-link.active{color:white;background:rgba(201,162,39,0.1);border-left-color:var(--gold)}
.nav-link i{width:20px;margin-right:10px;font-size:15px}
.badge-red{margin-left:auto;background:#ef4444;color:white;font-size:11px;padding:2px 7px;border-radius:10px}
.main{margin-left:250px;min-height:100vh}
.topbar{background:white;padding:14px 25px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 1px 3px rgba(0,0,0,0.06);position:sticky;top:0;z-index:100}
.topbar h4{margin:0;color:var(--primary);font-weight:600;font-size:18px}
.avatar{width:35px;height:35px;border-radius:50%;background:var(--primary);color:white;display:flex;align-items:center;justify-content:center;font-weight:600;font-size:13px}
.content{padding:25px}
.card{border:none;border-radius:12px;box-shadow:0 1px 3px rgba(0,0,0,0.06);margin-bottom:20px}
.card-header{background:white;border-bottom:1px solid #f1f5f9;padding:16px 20px;font-weight:600;color:var(--primary);border-radius:12px 12px 0 0 !important}
.card-body{padding:20px}
.table th{background:#f8fafc;color:#64748b;font-size:12px;text-transform:uppercase;font-weight:600;padding:12px 16px;border:none}
.table td{padding:12px 16px;vertical-align:middle;font-size:14px;border-color:#f1f5f9}
.table tbody tr:hover{background:#f8fafc}
.badge-status{padding:4px 10px;border-radius:20px;font-size:12px;font-weight:500}
.s-pending{background:#fef3c7;color:#92400e}
.s-approved{background:#d1fae5;color:#065f46}
.s-completed{background:#dbeafe;color:#1e40af}
.s-cancelled{background:#fee2e2;color:#991b1b}
.s-unread{background:#dbeafe;color:#1e40af}
.s-read{background:#f3f4f6;color:#4b5563}
.s-replied{background:#d1fae5;color:#065f46}
.s-active{background:#d1fae5;color:#065f46}
.s-inactive{background:#fee2e2;color:#991b1b}
.btn-gold{background:var(--gold);color:white;border:none;padding:9px 22px;border-radius:8px;font-weight:500}
.btn-gold:hover{background:#b8941f;color:white}
.form-control,.form-select{border:2px solid #e2e8f0;border-radius:8px;padding:10px 14px;font-size:14px}
.form-control:focus,.form-select:focus{border-color:var(--gold);box-shadow:0 0 0 3px rgba(201,162,39,0.1)}
.btn-act{width:30px;height:30px;border-radius:6px;border:none;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;font-size:13px;margin:0 2px}
.btn-view{background:#dbeafe;color:#1e40af}
.btn-edit{background:#fef3c7;color:#92400e}
.btn-del{background:#fee2e2;color:#991b1b}
@media(max-width:991px){.sidebar{transform:translateX(-100%)}.sidebar.open{transform:translateX(0)}.main{margin-left:0}}
</style>
</head>
<body>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="fas fa-balance-scale"></i></div>
        <div class="brand-text"><?php echo htmlspecialchars($settings->getSiteName()); ?><br><small style="color:#94a3b8;font-size:11px">Admin Panel</small></div>
    </div>
    <nav style="padding:10px 0">
        <div class="nav-label">Main</div>
        <a href="/admin/dashboard.php" class="nav-link <?php echo $currentPage=='dashboard.php'?'active':''; ?>"><i class="fas fa-th-large"></i>Dashboard</a>
        <a href="/admin/appointments.php" class="nav-link <?php echo $currentPage=='appointments.php'?'active':''; ?>"><i class="fas fa-calendar-check"></i>Appointments<?php if($pendingAppts>0):?><span class="badge-red"><?php echo $pendingAppts;?></span><?php endif;?></a>
        <a href="/admin/clients.php" class="nav-link <?php echo $currentPage=='clients.php'?'active':''; ?>"><i class="fas fa-users"></i>Clients</a>
        <a href="/admin/messages.php" class="nav-link <?php echo $currentPage=='messages.php'?'active':''; ?>"><i class="fas fa-envelope"></i>Messages<?php if($unreadMessages>0):?><span class="badge-red"><?php echo $unreadMessages;?></span><?php endif;?></a>
        <div class="nav-label">Management</div>
        <a href="/admin/categories.php" class="nav-link <?php echo $currentPage=='categories.php'?'active':''; ?>"><i class="fas fa-folder-open"></i>Categories</a>
        <a href="/admin/case-details.php" class="nav-link <?php echo $currentPage=='case-details.php'?'active':''; ?>"><i class="fas fa-file-alt"></i>Case Details</a>
        <a href="/admin/settings.php" class="nav-link <?php echo $currentPage=='settings.php'?'active':''; ?>"><i class="fas fa-cog"></i>Settings</a>
        <div class="nav-label">Account</div>
        <a href="/" target="_blank" class="nav-link"><i class="fas fa-eye"></i>View Website</a>
        <a href="/admin/logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i>Logout</a>
    </nav>
</aside>
<div class="main">
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-light d-lg-none" onclick="document.getElementById('sidebar').classList.toggle('open')"><i class="fas fa-bars"></i></button>
            <h4><?php echo htmlspecialchars($pageTitle); ?></h4>
        </div>
        <div class="d-flex align-items-center gap-2">
            <div class="avatar"><?php echo strtoupper(substr($adminName,0,2)); ?></div>
            <span style="font-size:14px"><?php echo htmlspecialchars($adminName); ?></span>
            <a href="/admin/logout.php" class="btn btn-sm btn-outline-danger ms-2"><i class="fas fa-sign-out-alt"></i></a>
        </div>
    </div>
    <div class="content">
<?php
// Show flash message if any
if(function_exists('session_status') && session_status()===PHP_SESSION_ACTIVE && isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    echo '<div class="alert alert-'.$flash['type'].' alert-dismissible fade show"><i class="fas fa-info-circle me-2"></i>'.htmlspecialchars($flash['message']).'<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
}
?>
