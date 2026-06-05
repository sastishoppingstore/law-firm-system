<?php
ini_set('display_errors', 0);
error_reporting(0);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/BaseModel.php';
require_once __DIR__ . '/../includes/Security.php';
require_once __DIR__ . '/../includes/Session.php';
require_once __DIR__ . '/../includes/Language.php';
require_once __DIR__ . '/../models/Settings.php';
require_once __DIR__ . '/../models/Message.php';
require_once __DIR__ . '/../models/Appointment.php';
require_once __DIR__ . '/../models/Client.php';
require_once __DIR__ . '/../models/Category.php';

Session::init();
Session::requireAdmin();

$settings = new Settings();
$adminName = $_SESSION['user_name'] ?? 'Admin';

$totalAppointments = 0;
$pendingAppointments = 0;
$totalClients = 0;
$unreadMessages = 0;
$totalCategories = 0;
$recentAppointments = [];
$recentMessages = [];

try {
    $apptModel = new Appointment();
    $stats = $apptModel->getStats();
    $totalAppointments = $stats['total'] ?? 0;
    $pendingAppointments = $stats['pending'] ?? 0;
    $recentAppointments = $apptModel->getRecent(5);
} catch(Exception $e) {}

try {
    $clientModel = new Client();
    $cs = $clientModel->getStats();
    $totalClients = $cs['total'] ?? 0;
} catch(Exception $e) {}

try {
    $msgModel = new Message();
    $unreadMessages = $msgModel->count("status = 'unread'");
    $recentMessages = $msgModel->getRecentUnread(5);
} catch(Exception $e) {}

try {
    $catModel = new Category();
    $totalCategories = count($catModel->getActive());
} catch(Exception $e) {}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
:root{--primary:#1a365d;--gold:#c9a227;--sidebar-bg:#0f172a}
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Segoe UI',sans-serif;background:#f1f5f9}
.sidebar{position:fixed;top:0;left:0;width:250px;height:100vh;background:var(--sidebar-bg);overflow-y:auto;z-index:1000}
.sidebar-brand{padding:20px;border-bottom:1px solid rgba(255,255,255,0.05);display:flex;align-items:center;gap:12px}
.brand-icon{width:40px;height:40px;background:var(--gold);border-radius:8px;display:flex;align-items:center;justify-content:center;color:white}
.brand-text{color:white;font-size:15px;font-weight:600}
.nav-section{padding:15px 0}
.nav-label{padding:8px 20px;font-size:11px;text-transform:uppercase;color:#475569;letter-spacing:1px}
.nav-link{display:flex;align-items:center;padding:11px 20px;color:#94a3b8;text-decoration:none;border-left:3px solid transparent;transition:.2s}
.nav-link:hover,.nav-link.active{color:white;background:rgba(201,162,39,0.1);border-left-color:var(--gold)}
.nav-link i{width:22px;margin-right:10px}
.badge-red{margin-left:auto;background:#ef4444;color:white;font-size:11px;padding:2px 7px;border-radius:10px}
.main{margin-left:250px;min-height:100vh}
.topbar{background:white;padding:15px 25px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 1px 3px rgba(0,0,0,0.05);position:sticky;top:0;z-index:100}
.topbar h4{margin:0;color:var(--primary);font-weight:600}
.user-info{display:flex;align-items:center;gap:10px}
.avatar{width:36px;height:36px;border-radius:50%;background:var(--primary);color:white;display:flex;align-items:center;justify-content:center;font-weight:600}
.content{padding:25px}
.stat-card{background:white;border-radius:12px;padding:22px;box-shadow:0 1px 3px rgba(0,0,0,0.05)}
.stat-icon{width:48px;height:48px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;margin-bottom:12px}
.stat-val{font-size:26px;font-weight:700;color:var(--primary)}
.stat-lbl{color:#94a3b8;font-size:13px;margin-top:4px}
.card{border:none;border-radius:12px;box-shadow:0 1px 3px rgba(0,0,0,0.05)}
.card-header{background:white;border-bottom:1px solid #f1f5f9;padding:16px 20px;font-weight:600;color:var(--primary)}
.table th{background:#f8fafc;color:#64748b;font-size:12px;text-transform:uppercase;font-weight:600;padding:12px 16px;border:none}
.table td{padding:12px 16px;vertical-align:middle;font-size:14px;border-color:#f1f5f9}
.badge-status{padding:4px 10px;border-radius:20px;font-size:12px;font-weight:500}
.s-pending{background:#fef3c7;color:#92400e}
.s-approved{background:#d1fae5;color:#065f46}
.s-completed{background:#dbeafe;color:#1e40af}
.s-cancelled{background:#fee2e2;color:#991b1b}
@media(max-width:991px){.sidebar{transform:translateX(-100%)}.main{margin-left:0}}
</style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="fas fa-balance-scale"></i></div>
        <div class="brand-text"><?php echo htmlspecialchars($settings->getSiteName()); ?></div>
    </div>
    <nav class="nav-section">
        <div class="nav-label">Main</div>
        <a href="/admin/dashboard.php" class="nav-link active"><i class="fas fa-th-large"></i> Dashboard</a>
        <a href="/admin/appointments.php" class="nav-link"><i class="fas fa-calendar-check"></i> Appointments <?php if($pendingAppointments>0): ?><span class="badge-red"><?php echo $pendingAppointments; ?></span><?php endif; ?></a>
        <a href="/admin/clients.php" class="nav-link"><i class="fas fa-users"></i> Clients</a>
        <a href="/admin/messages.php" class="nav-link"><i class="fas fa-envelope"></i> Messages <?php if($unreadMessages>0): ?><span class="badge-red"><?php echo $unreadMessages; ?></span><?php endif; ?></a>
        <div class="nav-label">Management</div>
        <a href="/admin/categories.php" class="nav-link"><i class="fas fa-folder-open"></i> Categories</a>
        <a href="/admin/case-details.php" class="nav-link"><i class="fas fa-file-alt"></i> Case Details</a>
        <a href="/admin/settings.php" class="nav-link"><i class="fas fa-cog"></i> Settings</a>
        <div class="nav-label">Account</div>
        <a href="/admin/logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</aside>

<div class="main">
    <div class="topbar">
        <h4><i class="fas fa-th-large me-2"></i>Dashboard</h4>
        <div class="user-info">
            <a href="/" target="_blank" class="btn btn-sm btn-outline-secondary me-2"><i class="fas fa-eye me-1"></i>View Site</a>
            <div class="avatar"><?php echo strtoupper(substr($adminName,0,2)); ?></div>
            <span style="font-size:14px;font-weight:500"><?php echo htmlspecialchars($adminName); ?></span>
            <a href="/admin/logout.php" class="btn btn-sm btn-outline-danger"><i class="fas fa-sign-out-alt"></i></a>
        </div>
    </div>

    <div class="content">
        <!-- Stats -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#dbeafe;color:#1e40af"><i class="fas fa-calendar-check"></i></div>
                    <div class="stat-val"><?php echo $totalAppointments; ?></div>
                    <div class="stat-lbl">Total Appointments</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#fef3c7;color:#92400e"><i class="fas fa-clock"></i></div>
                    <div class="stat-val"><?php echo $pendingAppointments; ?></div>
                    <div class="stat-lbl">Pending</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#d1fae5;color:#065f46"><i class="fas fa-users"></i></div>
                    <div class="stat-val"><?php echo $totalClients; ?></div>
                    <div class="stat-lbl">Total Clients</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#fee2e2;color:#991b1b"><i class="fas fa-envelope"></i></div>
                    <div class="stat-val"><?php echo $unreadMessages; ?></div>
                    <div class="stat-lbl">Unread Messages</div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <!-- Recent Appointments -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-calendar-check me-2" style="color:var(--gold)"></i>Recent Appointments</span>
                        <a href="/admin/appointments.php" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead><tr><th>Client</th><th>Case</th><th>Date</th><th>Status</th></tr></thead>
                            <tbody>
                            <?php if(empty($recentAppointments)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-4">No appointments yet</td></tr>
                            <?php else: foreach($recentAppointments as $a): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($a['client_name']); ?></strong><br><small class="text-muted"><?php echo htmlspecialchars($a['client_phone']); ?></small></td>
                                <td><?php echo htmlspecialchars($a['case_type_name'] ?? 'N/A'); ?></td>
                                <td><?php echo date('M d, Y', strtotime($a['preferred_date'])); ?></td>
                                <td><span class="badge-status s-<?php echo $a['status']; ?>"><?php echo ucfirst($a['status']); ?></span></td>
                            </tr>
                            <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header"><i class="fas fa-bolt me-2" style="color:var(--gold)"></i>Quick Actions</div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="/admin/appointments.php" class="btn btn-outline-primary text-start"><i class="fas fa-calendar-check me-2"></i>Manage Appointments</a>
                            <a href="/admin/categories.php" class="btn btn-outline-primary text-start"><i class="fas fa-folder me-2"></i>Manage Categories</a>
                            <a href="/admin/settings.php" class="btn btn-outline-primary text-start"><i class="fas fa-cog me-2"></i>Site Settings</a>
                            <a href="/" target="_blank" class="btn btn-outline-success text-start"><i class="fas fa-eye me-2"></i>View Website</a>
                        </div>
                    </div>
                </div>

                <?php if(!empty($recentMessages)): ?>
                <div class="card mt-3">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-envelope me-2" style="color:var(--gold)"></i>New Messages</span>
                        <a href="/admin/messages.php" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="list-group list-group-flush">
                    <?php foreach($recentMessages as $msg): ?>
                        <div class="list-group-item" style="font-size:13px">
                            <strong><?php echo htmlspecialchars($msg['name']); ?></strong><br>
                            <span class="text-muted"><?php echo htmlspecialchars(substr($msg['subject'],0,45)); ?></span>
                        </div>
                    <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
