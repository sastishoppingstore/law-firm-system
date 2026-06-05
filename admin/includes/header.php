<?php
/**
 * Admin Panel Header
 */
if (session_status() === PHP_SESSION_NONE) {
    require_once __DIR__ . '/../includes/Session.php';
}
Session::init();
require_once __DIR__ . '/../includes/Language.php';
require_once __DIR__ . '/../models/Settings.php';
require_once __DIR__ . '/../models/BaseModel.php';
require_once __DIR__ . '/../models/Message.php';
require_once __DIR__ . '/../models/Appointment.php';

Session::requireAdmin();

$settings = new Settings();
$adminName = $_SESSION['user_name'] ?? 'Admin';
$unreadMessages = 0;

try {
    $msgModel = new Message();
    $unreadMessages = $msgModel->count("status = 'unread'");
} catch (Exception $e) {
    $unreadMessages = 0;
}

$pageTitle = $pageTitle ?? 'Dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo Security::xssClean($pageTitle); ?> - Admin Panel</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --sidebar-width: 260px;
            --primary-color: #1a365d;
            --secondary-color: #c9a227;
            --accent-color: #d4af37;
            --sidebar-bg: #0f172a;
            --sidebar-hover: rgba(201, 162, 39, 0.1);
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #f1f5f9;
            color: #334155;
        }
        
        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            color: #94a3b8;
            z-index: 1000;
            overflow-y: auto;
            transition: all 0.3s ease;
        }
        
        .sidebar-brand {
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .sidebar-brand-icon {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, #c9a227 0%, #d4af37 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
        }
        
        .sidebar-brand h5 {
            color: white;
            margin: 0;
            font-size: 16px;
            font-weight: 600;
        }
        
        .sidebar-brand small {
            font-size: 11px;
            color: #94a3b8;
        }
        
        .nav-menu {
            padding: 15px 0;
        }
        
        .nav-title {
            padding: 10px 20px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #64748b;
            font-weight: 600;
        }
        
        .nav-item {
            padding: 0;
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #94a3b8;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        
        .nav-link:hover,
        .nav-link.active {
            color: white;
            background: var(--sidebar-hover);
            border-left-color: var(--secondary-color);
        }
        
        .nav-link i {
            width: 24px;
            margin-right: 12px;
            font-size: 16px;
        }
        
        .badge-count {
            margin-left: auto;
            background: #ef4444;
            color: white;
            font-size: 11px;
            padding: 2px 8px;
            border-radius: 10px;
        }
        
        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: all 0.3s ease;
        }
        
        /* Topbar */
        .topbar {
            background: white;
            padding: 15px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .topbar-title h4 {
            margin: 0;
            color: var(--primary-color);
            font-weight: 600;
        }
        
        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .topbar-btn {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #f1f5f9;
            border: none;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .topbar-btn:hover {
            background: #e2e8f0;
            color: var(--primary-color);
        }
        
        .topbar-btn .badge {
            position: absolute;
            top: -5px;
            right: -5px;
            font-size: 10px;
        }
        
        .user-dropdown {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            padding: 5px 10px;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        
        .user-dropdown:hover {
            background: #f1f5f9;
        }
        
        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, #1a365d 0%, #2c5282 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
        }
        
        /* Content Area */
        .content-area {
            padding: 30px;
        }
        
        /* Stats Cards */
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 15px;
        }
        
        .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: var(--primary-color);
            margin: 0;
        }
        
        .stat-label {
            color: #94a3b8;
            font-size: 14px;
            margin: 5px 0 0;
        }
        
        /* Cards */
        .content-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        
        .card-header-custom {
            padding: 20px 25px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .card-header-custom h5 {
            margin: 0;
            color: var(--primary-color);
            font-weight: 600;
        }
        
        .card-body-custom {
            padding: 25px;
        }
        
        /* Tables */
        .table-custom {
            width: 100%;
            margin: 0;
        }
        
        .table-custom thead th {
            background: #f8fafc;
            color: #64748b;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 15px 20px;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .table-custom tbody td {
            padding: 15px 20px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            font-size: 14px;
        }
        
        .table-custom tbody tr:hover {
            background: #f8fafc;
        }
        
        /* Status Badges */
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-approved { background: #d1fae5; color: #065f46; }
        .status-completed { background: #dbeafe; color: #1e40af; }
        .status-cancelled { background: #fee2e2; color: #991b1b; }
        .status-read { background: #f3f4f6; color: #4b5563; }
        .status-unread { background: #dbeafe; color: #1e40af; }
        .status-replied { background: #d1fae5; color: #065f46; }
        
        /* Buttons */
        .btn-gold {
            background: linear-gradient(135deg, #c9a227 0%, #d4af37 100%);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-gold:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(201, 162, 39, 0.3);
        }
        
        .btn-action {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            margin: 0 2px;
        }
        
        .btn-view { background: #dbeafe; color: #1e40af; }
        .btn-edit { background: #fef3c7; color: #92400e; }
        .btn-delete { background: #fee2e2; color: #991b1b; }
        
        .btn-action:hover {
            transform: translateY(-2px);
        }
        
        /* Forms */
        .form-control-admin {
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .form-control-admin:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(201, 162, 39, 0.1);
        }
        
        /* Responsive */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
        }
        
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in {
            animation: fadeIn 0.4s ease forwards;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="sidebar-brand-icon">
                <i class="fas fa-balance-scale"></i>
            </div>
            <div>
                <h5><?php echo $settings->getSiteName(); ?></h5>
                <small>Admin Panel</small>
            </div>
        </div>
        
        <nav class="nav-menu">
            <div class="nav-title">Main</div>
            
            <div class="nav-item">
                <a href="/admin/dashboard.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                    <i class="fas fa-th-large"></i> Dashboard
                </a>
            </div>
            
            <div class="nav-item">
                <a href="/admin/appointments.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'appointments.php' ? 'active' : ''; ?>">
                    <i class="fas fa-calendar-check"></i> Appointments
                    <?php 
                    try {
                        $apptModel = new Appointment();
                        $pendingCount = $apptModel->count("status = 'pending'");
                        if ($pendingCount > 0): 
                    ?>
                    <span class="badge-count"><?php echo $pendingCount; ?></span>
                    <?php endif; } catch (Exception $e) {} ?>
                </a>
            </div>
            
            <div class="nav-item">
                <a href="/admin/clients.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'clients.php' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i> Clients
                </a>
            </div>
            
            <div class="nav-item">
                <a href="/admin/messages.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'messages.php' ? 'active' : ''; ?>">
                    <i class="fas fa-envelope"></i> Messages
                    <?php if ($unreadMessages > 0): ?>
                    <span class="badge-count"><?php echo $unreadMessages; ?></span>
                    <?php endif; ?>
                </a>
            </div>
            
            <div class="nav-title">Management</div>
            
            <div class="nav-item">
                <a href="/admin/categories.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'active' : ''; ?>">
                    <i class="fas fa-folder-open"></i> Case Categories
                </a>
            </div>
            
            <div class="nav-item">
                <a href="/admin/case-details.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'case-details.php' ? 'active' : ''; ?>">
                    <i class="fas fa-file-alt"></i> Case Details
                </a>
            </div>
            
            <div class="nav-item">
                <a href="/admin/settings.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>">
                    <i class="fas fa-cog"></i> Site Settings
                </a>
            </div>
            
            <div class="nav-title">Account</div>
            
            <div class="nav-item">
                <a href="/admin/logout.php" class="nav-link">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </nav>
    </aside>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Topbar -->
        <header class="topbar">
            <div class="d-flex align-items-center">
                <button class="btn btn-sm btn-light me-3 d-lg-none" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="topbar-title">
                    <h4><?php echo Security::xssClean($pageTitle); ?></h4>
                </div>
            </div>
            
            <div class="topbar-actions">
                <a href="/" target="_blank" class="topbar-btn" title="View Website">
                    <i class="fas fa-external-link-alt"></i>
                </a>
                
                <div class="dropdown">
                    <div class="user-dropdown" data-bs-toggle="dropdown">
                        <div class="user-avatar"><?php echo strtoupper(substr($adminName, 0, 2)); ?></div>
                        <div class="d-none d-md-block">
                            <span class="fw-medium" style="font-size: 14px;"><?php echo Security::xssClean($adminName); ?></span>
                            <i class="fas fa-chevron-down ms-2" style="font-size: 10px; color: #94a3b8;"></i>
                        </div>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="/admin/settings.php"><i class="fas fa-cog me-2"></i>Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="/admin/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </header>
        
        <!-- Content Area -->
        <div class="content-area">
            <?php if ($flash = Session::getFlash()): ?>
            <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show" role="alert">
                <?php echo Security::xssClean($flash['message']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
