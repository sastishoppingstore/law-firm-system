<?php
/**
 * Admin - Manage Messages
 */
$pageTitle = 'Contact Messages';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/BaseModel.php';
require_once __DIR__ . '/../includes/Security.php';
require_once __DIR__ . '/../includes/Session.php';
require_once __DIR__ . '/../models/Message.php';

Session::init();
require __DIR__ . '/includes/layout.php';

$messageModel = new Message();

// Handle actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];
    
    if ($action === 'read') {
        $messageModel->markAsRead($id);
    } elseif ($action === 'delete') {
        $messageModel->delete($id);
        Session::setFlash('success', 'Message deleted.');
    }
    
    header('Location: /admin/messages.php');
    exit;
}

// Handle reply
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply_message'])) {
    $id = intval($_POST['message_id'] ?? 0);
    $reply = Security::sanitize($_POST['reply_message'], 'string');
    if ($id && $reply) {
        $messageModel->addReply($id, $reply);
        Session::setFlash('success', 'Reply sent successfully.');
    }
    header('Location: /admin/messages.php');
    exit;
}

$status = $_GET['status'] ?? null;
$page = intval($_GET['page'] ?? 1);
$result = $messageModel->getFiltered($status, $page, 15);
$messages = $result['data'];
$totalPages = $result['last_page'];
?>

<!-- Filter Tabs -->
<div class="content-card mb-4">
    <div class="card-body-custom">
        <div class="d-flex gap-2">
            <a href="/admin/messages.php" class="btn <?php echo !$status ? 'btn-primary' : 'btn-outline-primary'; ?>">All</a>
            <a href="?status=unread" class="btn <?php echo $status == 'unread' ? 'btn-primary' : 'btn-outline-primary'; ?>">
                Unread <?php $unreadCount = $messageModel->count("status = 'unread'"); if ($unreadCount > 0): ?><span class="badge bg-danger ms-1"><?php echo $unreadCount; ?></span><?php endif; ?>
            </a>
            <a href="?status=read" class="btn <?php echo $status == 'read' ? 'btn-primary' : 'btn-outline-primary'; ?>">Read</a>
            <a href="?status=replied" class="btn <?php echo $status == 'replied' ? 'btn-primary' : 'btn-outline-primary'; ?>">Replied</a>
        </div>
    </div>
</div>

<!-- Messages List -->
<div class="content-card">
    <div class="card-body-custom p-0">
        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th style="width: 30px;"></th>
                        <th>From</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $msg): 
                        $isUnread = $msg['status'] == 'unread';
                    ?>
                    <tr class="<?php echo $isUnread ? 'fw-bold' : ''; ?>" style="background: <?php echo $isUnread ? '#eff6ff' : ''; ?>;">
                        <td>
                            <?php if ($isUnread): ?>
                            <i class="fas fa-envelope text-primary"></i>
                            <?php else: ?>
                            <i class="fas fa-envelope-open text-muted"></i>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong><?php echo Security::xssClean($msg['name']); ?></strong><br>
                            <small class="text-muted"><?php echo Security::xssClean($msg['email']); ?></small>
                            <?php if ($msg['phone']): ?><br><small class="text-muted"><?php echo $msg['phone']; ?></small><?php endif; ?>
                        </td>
                        <td><?php echo Security::xssClean($msg['subject']); ?></td>
                        <td><?php echo Security::xssClean(substr($msg['message'], 0, 80)); ?><?php echo strlen($msg['message']) > 80 ? '...' : ''; ?></td>
                        <td><?php echo date('M d, Y H:i', strtotime($msg['created_at'])); ?></td>
                        <td>
                            <span class="status-badge status-<?php echo $msg['status']; ?>">
                                <?php echo ucfirst($msg['status']); ?>
                            </span>
                        </td>
                        <td>
                            <button type="button" class="btn-action btn-view" data-bs-toggle="modal" data-bs-target="#msgModal<?php echo $msg['id']; ?>" title="View">
                                <i class="fas fa-eye"></i>
                            </button>
                            <?php if ($isUnread): ?>
                            <a href="?action=read&id=<?php echo $msg['id']; ?>" class="btn-action btn-edit" title="Mark as Read"><i class="fas fa-check"></i></a>
                            <?php endif; ?>
                            <a href="?action=delete&id=<?php echo $msg['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Delete?')" title="Delete"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    
                    <!-- Message Modal -->
                    <div class="modal fade" id="msgModal<?php echo $msg['id']; ?>" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title"><?php echo Security::xssClean($msg['subject']); ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <strong>From:</strong> <?php echo Security::xssClean($msg['name']); ?> (<?php echo $msg['email']; ?>)
                                        <?php if ($msg['phone']): ?><br><strong>Phone:</strong> <?php echo $msg['phone']; ?><?php endif; ?>
                                    </div>
                                    <div class="p-3 bg-light rounded">
                                        <?php echo nl2br(Security::xssClean($msg['message'])); ?>
                                    </div>
                                    
                                    <?php if ($msg['admin_reply']): ?>
                                    <div class="mt-3 p-3 bg-success bg-opacity-10 rounded">
                                        <strong><i class="fas fa-reply me-2"></i>Your Reply:</strong><br>
                                        <?php echo nl2br(Security::xssClean($msg['admin_reply'])); ?>
                                    </div>
                                    <?php else: ?>
                                    <form method="POST" class="mt-3">
                                        <input type="hidden" name="message_id" value="<?php echo $msg['id']; ?>">
                                        <div class="mb-3">
                                            <label class="form-label">Reply</label>
                                            <textarea name="reply_message" class="form-control" rows="3" required></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-sm">Send Reply</button>
                                    </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php if (empty($messages)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">No messages found</td></tr>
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
                        <a class="page-link" href="?page=<?php echo $i; ?>&status=<?php echo $status; ?>"><?php echo $i; ?></a>
                    </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/includes/layout_footer.php'; ?>
