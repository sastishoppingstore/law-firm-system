<?php
/**
 * Admin - Manage Appointments
 */
$pageTitle = 'Manage Appointments';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/BaseModel.php';
require_once __DIR__ . '/../includes/Security.php';
require_once __DIR__ . '/../includes/Session.php';
require_once __DIR__ . '/../models/Appointment.php';
require_once __DIR__ . '/../models/Category.php';

Session::init();
require __DIR__ . '/includes/layout.php';

$appointmentModel = new Appointment();
$categoryModel = new Category();

// Handle status update
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = intval($_GET['id']);
    
    if (in_array($action, ['pending', 'approved', 'completed', 'cancelled'])) {
        $appointmentModel->updateStatus($id, $action);
        Session::setFlash('success', 'Appointment status updated successfully.');
        header('Location: /admin/appointments.php');
        exit;
    }
    
    if ($action === 'delete') {
        $appointmentModel->delete($id);
        Session::setFlash('success', 'Appointment deleted successfully.');
        header('Location: /admin/appointments.php');
        exit;
    }
}

// Handle view single appointment
$viewAppointment = null;
if (isset($_GET['view'])) {
    $viewAppointment = $appointmentModel->find(intval($_GET['view']));
}

// Filters
$filters = [
    'status' => $_GET['status'] ?? '',
    'case_type' => $_GET['case_type'] ?? '',
    'search' => $_GET['search'] ?? '',
    'date_from' => $_GET['date_from'] ?? '',
    'date_to' => $_GET['date_to'] ?? ''
];

$page = intval($_GET['page'] ?? 1);
$perPage = 10;

$result = $appointmentModel->getFiltered(array_filter($filters), $page, $perPage);
$appointments = $result['data'];
$totalPages = $result['last_page'];
$totalRecords = $result['total'];

$categories = $categoryModel->getActive();
?>

<!-- Filters -->
<div class="content-card mb-4">
    <div class="card-body-custom">
        <form method="GET" class="row g-3">
            <div class="col-lg-3 col-md-4">
                <label class="form-label" style="font-size: 13px; font-weight: 500;">Search</label>
                <input type="text" name="search" class="form-control form-control-admin" placeholder="Name, phone, email..." 
                       value="<?php echo Security::xssClean($filters['search']); ?>">
            </div>
            <div class="col-lg-2 col-md-3">
                <label class="form-label" style="font-size: 13px; font-weight: 500;">Status</label>
                <select name="status" class="form-select form-control-admin">
                    <option value="">All Status</option>
                    <option value="pending" <?php echo $filters['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="approved" <?php echo $filters['status'] == 'approved' ? 'selected' : ''; ?>>Approved</option>
                    <option value="completed" <?php echo $filters['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                    <option value="cancelled" <?php echo $filters['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                </select>
            </div>
            <div class="col-lg-2 col-md-3">
                <label class="form-label" style="font-size: 13px; font-weight: 500;">Case Type</label>
                <select name="case_type" class="form-select form-control-admin">
                    <option value="">All Types</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php echo $filters['case_type'] == $cat['id'] ? 'selected' : ''; ?>>
                        <?php echo Security::xssClean($cat['name_en']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-lg-2 col-md-3">
                <label class="form-label" style="font-size: 13px; font-weight: 500;">Date From</label>
                <input type="date" name="date_from" class="form-control form-control-admin" value="<?php echo $filters['date_from']; ?>">
            </div>
            <div class="col-lg-2 col-md-3">
                <label class="form-label" style="font-size: 13px; font-weight: 500;">Date To</label>
                <input type="date" name="date_to" class="form-control form-control-admin" value="<?php echo $filters['date_to']; ?>">
            </div>
            <div class="col-lg-1 col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-gold w-100"><i class="fas fa-filter"></i></button>
            </div>
        </form>
    </div>
</div>

<?php if ($viewAppointment): ?>
<!-- View Single Appointment -->
<div class="content-card mb-4">
    <div class="card-header-custom">
        <h5>Appointment Details</h5>
        <a href="/admin/appointments.php" class="btn btn-sm btn-outline-secondary">Back to List</a>
    </div>
    <div class="card-body-custom">
        <div class="row g-4">
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr><td style="width: 150px;"><strong>Client Name:</strong></td><td><?php echo Security::xssClean($viewAppointment['client_name']); ?></td></tr>
                    <tr><td><strong>Phone:</strong></td><td><?php echo Security::xssClean($viewAppointment['client_phone']); ?></td></tr>
                    <tr><td><strong>Email:</strong></td><td><?php echo Security::xssClean($viewAppointment['client_email'] ?? 'N/A'); ?></td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr><td style="width: 150px;"><strong>Date:</strong></td><td><?php echo date('F d, Y', strtotime($viewAppointment['preferred_date'])); ?></td></tr>
                    <tr><td><strong>Time:</strong></td><td><?php echo $viewAppointment['preferred_time']; ?></td></tr>
                    <tr><td><strong>Status:</strong></td>
                        <td><span class="status-badge status-<?php echo $viewAppointment['status']; ?>"><?php echo ucfirst($viewAppointment['status']); ?></span></td>
                    </tr>
                </table>
            </div>
            <div class="col-12">
                <strong>Notes:</strong>
                <p class="text-muted"><?php echo nl2br(Security::xssClean($viewAppointment['notes'] ?? 'No notes')); ?></p>
            </div>
            <div class="col-12">
                <strong>Actions:</strong>
                <div class="mt-2">
                    <a href="?action=approved&id=<?php echo $viewAppointment['id']; ?>" class="btn btn-sm btn-success">Approve</a>
                    <a href="?action=completed&id=<?php echo $viewAppointment['id']; ?>" class="btn btn-sm btn-primary">Complete</a>
                    <a href="?action=cancelled&id=<?php echo $viewAppointment['id']; ?>" class="btn btn-sm btn-warning">Cancel</a>
                    <a href="?action=delete&id=<?php echo $viewAppointment['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Appointments List -->
<div class="content-card">
    <div class="card-header-custom">
        <h5>All Appointments (<?php echo $totalRecords; ?>)</h5>
    </div>
    <div class="card-body-custom p-0">
        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Client</th>
                        <th>Case Type</th>
                        <th>Date & Time</th>
                        <th>Notes</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $appt): ?>
                    <tr>
                        <td>#<?php echo $appt['id']; ?></td>
                        <td>
                            <strong><?php echo Security::xssClean($appt['client_name']); ?></strong><br>
                            <small class="text-muted"><?php echo Security::xssClean($appt['client_phone']); ?></small>
                        </td>
                        <td>
                            <span class="badge" style="background: <?php echo $appt['case_color'] ?? '#1a365d'; ?>20; color: <?php echo $appt['case_color'] ?? '#1a365d'; ?>;">
                                <?php echo Security::xssClean($appt['case_type_name'] ?? 'N/A'); ?>
                            </span>
                        </td>
                        <td>
                            <?php echo date('M d, Y', strtotime($appt['preferred_date'])); ?><br>
                            <small class="text-muted"><?php echo $appt['preferred_time']; ?></small>
                        </td>
                        <td><?php echo Security::xssClean(substr($appt['notes'] ?? '', 0, 50)); ?><?php echo strlen($appt['notes'] ?? '') > 50 ? '...' : ''; ?></td>
                        <td>
                            <span class="status-badge status-<?php echo $appt['status']; ?>">
                                <?php echo ucfirst($appt['status']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="?view=<?php echo $appt['id']; ?>" class="btn-action btn-view" title="View"><i class="fas fa-eye"></i></a>
                            <div class="dropdown d-inline-block">
                                <button class="btn-action btn-edit" data-bs-toggle="dropdown" title="Change Status"><i class="fas fa-edit"></i></button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="?action=pending&id=<?php echo $appt['id']; ?>">Mark as Pending</a></li>
                                    <li><a class="dropdown-item" href="?action=approved&id=<?php echo $appt['id']; ?>">Mark as Approved</a></li>
                                    <li><a class="dropdown-item" href="?action=completed&id=<?php echo $appt['id']; ?>">Mark as Completed</a></li>
                                    <li><a class="dropdown-item" href="?action=cancelled&id=<?php echo $appt['id']; ?>">Mark as Cancelled</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item text-danger" href="?action=delete&id=<?php echo $appt['id']; ?>" onclick="return confirm('Delete this appointment?')">Delete</a></li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($appointments)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            <i class="fas fa-inbox fa-2x mb-3 d-block"></i>
                            No appointments found
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <?php if ($totalPages > 1): ?>
        <div class="p-3">
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center mb-0">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $i; ?>&status=<?php echo $filters['status']; ?>&case_type=<?php echo $filters['case_type']; ?>&search=<?php echo urlencode($filters['search']); ?>"><?php echo $i; ?></a>
                    </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/includes/layout_footer.php'; ?>
