<?php
/**
 * Admin - Manage Clients
 */
$pageTitle = 'Manage Clients';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/BaseModel.php';
require_once __DIR__ . '/../includes/Security.php';
require_once __DIR__ . '/../includes/Session.php';
require_once __DIR__ . '/../models/Client.php';

Session::init();
require __DIR__ . '/includes/layout.php';

$clientModel = new Client();

// Handle delete
if (isset($_GET['delete'])) {
    $clientModel->delete(intval($_GET['delete']));
    Session::setFlash('success', 'Client deleted successfully.');
    header('Location: /admin/clients.php');
    exit;
}

// Search
$search = $_GET['search'] ?? '';
if ($search) {
    $clients = $clientModel->search($search);
} else {
    $clients = $clientModel->all('created_at DESC');
}

$stats = $clientModel->getStats();
?>

<!-- Stats -->
<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(26, 54, 93, 0.1); color: #1a365d;">
                <i class="fas fa-users"></i>
            </div>
            <h3 class="stat-value"><?php echo $stats['total']; ?></h3>
            <p class="stat-label">Total Clients</p>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(37, 211, 102, 0.1); color: #25d366;">
                <i class="fas fa-user-check"></i>
            </div>
            <h3 class="stat-value"><?php echo $stats['active']; ?></h3>
            <p class="stat-label">Active Clients</p>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(201, 162, 39, 0.1); color: #c9a227;">
                <i class="fas fa-user-plus"></i>
            </div>
            <h3 class="stat-value"><?php echo $stats['new_this_month']; ?></h3>
            <p class="stat-label">New This Month</p>
        </div>
    </div>
</div>

<!-- Search -->
<div class="content-card mb-4">
    <div class="card-body-custom">
        <form method="GET" class="row g-3">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search by name, email, phone, CNIC..." 
                           value="<?php echo Security::xssClean($search); ?>">
                </div>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-gold w-100">Search</button>
            </div>
            <?php if ($search): ?>
            <div class="col-md-2">
                <a href="/admin/clients.php" class="btn btn-outline-secondary w-100">Clear</a>
            </div>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Clients List -->
<div class="content-card">
    <div class="card-header-custom">
        <h5>Clients (<?php echo count($clients); ?>)</h5>
    </div>
    <div class="card-body-custom p-0">
        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>CNIC</th>
                        <th>City</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($clients as $client): ?>
                    <tr>
                        <td>#<?php echo $client['id']; ?></td>
                        <td><strong><?php echo Security::xssClean($client['name']); ?></strong></td>
                        <td>
                            <?php echo Security::xssClean($client['phone']); ?><br>
                            <small class="text-muted"><?php echo Security::xssClean($client['email'] ?? ''); ?></small>
                        </td>
                        <td><?php echo Security::xssClean($client['cnic'] ?? '-'); ?></td>
                        <td><?php echo Security::xssClean($client['city'] ?? '-'); ?></td>
                        <td>
                            <span class="status-badge status-<?php echo $client['status'] == 'active' ? 'approved' : 'cancelled'; ?>">
                                <?php echo ucfirst($client['status']); ?>
                            </span>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($client['created_at'])); ?></td>
                        <td>
                            <a href="?delete=<?php echo $client['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Delete this client?')" title="Delete"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($clients)): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">No clients found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/layout_footer.php'; ?>
