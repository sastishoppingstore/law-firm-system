<?php
/**
 * Admin - Manage Case Categories
 */
$pageTitle = 'Case Categories';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/BaseModel.php';
require_once __DIR__ . '/../includes/Security.php';
require_once __DIR__ . '/../includes/Session.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/CaseDetail.php';

Session::init();
require __DIR__ . '/includes/layout.php';

$categoryModel = new Category();
$caseDetailModel = new CaseDetail();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfToken = $_POST['csrf_token'] ?? '';
    
    if (!Security::validateToken($csrfToken)) {
        Session::setFlash('danger', 'Invalid security token.');
    } else {
        $id = intval($_POST['id'] ?? 0);
        $data = [
            'name_en' => Security::sanitize($_POST['name_en'] ?? '', 'string'),
            'name_ur' => $_POST['name_ur'] ?? '',
            'slug' => Security::sanitize($_POST['slug'] ?? '', 'string'),
            'description_en' => Security::sanitize($_POST['description_en'] ?? '', 'string'),
            'description_ur' => $_POST['description_ur'] ?? '',
            'icon' => Security::sanitize($_POST['icon'] ?? 'fa-gavel', 'string'),
            'color' => Security::sanitize($_POST['color'] ?? '#1a365d', 'string'),
            'sort_order' => intval($_POST['sort_order'] ?? 0),
            'status' => Security::sanitize($_POST['status'] ?? 'active', 'string')
        ];
        
        // Generate slug if empty
        if (empty($data['slug'])) {
            $data['slug'] = strtolower(str_replace(' ', '-', preg_replace('/[^a-zA-Z0-9\s]/', '', $data['name_en'])));
        }
        
        if ($id > 0) {
            // Update
            $categoryModel->update($id, $data);
            Session::setFlash('success', 'Category updated successfully.');
        } else {
            // Create
            $newId = $categoryModel->create($data);
            // Create default case detail
            if ($newId) {
                $caseDetailModel->seedForCategory($newId, $data['name_en']);
            }
            Session::setFlash('success', 'Category created successfully.');
        }
    }
    
    header('Location: /admin/categories.php');
    exit;
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $categoryModel->delete($id);
    Session::setFlash('success', 'Category deleted successfully.');
    header('Location: /admin/categories.php');
    exit;
}

// Get category to edit
$editCategory = null;
if (isset($_GET['edit'])) {
    $editCategory = $categoryModel->find(intval($_GET['edit']));
}

$categories = $categoryModel->all('sort_order ASC');
?>

<!-- Add/Edit Category -->
<div class="content-card mb-4">
    <div class="card-header-custom">
        <h5><?php echo $editCategory ? 'Edit Category' : 'Add New Category'; ?></h5>
    </div>
    <div class="card-body-custom">
        <form method="POST">
            <?php echo Security::csrfField(); ?>
            <input type="hidden" name="id" value="<?php echo $editCategory['id'] ?? 0; ?>">
            
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Name (English) *</label>
                    <input type="text" name="name_en" class="form-control form-control-admin" required 
                           value="<?php echo Security::xssClean($editCategory['name_en'] ?? ''); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Name (Urdu)</label>
                    <input type="text" name="name_ur" class="form-control form-control-admin" dir="rtl"
                           value="<?php echo $editCategory['name_ur'] ?? ''; ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Slug</label>
                    <input type="text" name="slug" class="form-control form-control-admin" 
                           placeholder="auto-generated-if-empty"
                           value="<?php echo Security::xssClean($editCategory['slug'] ?? ''); ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Description (English)</label>
                    <textarea name="description_en" class="form-control form-control-admin" rows="2"><?php echo Security::xssClean($editCategory['description_en'] ?? ''); ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Description (Urdu)</label>
                    <textarea name="description_ur" class="form-control form-control-admin" rows="2" dir="rtl"><?php echo $editCategory['description_ur'] ?? ''; ?></textarea>
                </div>
                <div class="col-md-3">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Icon Class</label>
                    <input type="text" name="icon" class="form-control form-control-admin" 
                           value="<?php echo Security::xssClean($editCategory['icon'] ?? 'fa-gavel'); ?>"
                           placeholder="fa-gavel">
                </div>
                <div class="col-md-2">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Color</label>
                    <input type="color" name="color" class="form-control form-control-admin" 
                           value="<?php echo Security::xssClean($editCategory['color'] ?? '#1a365d'); ?>"
                           style="height: 46px;">
                </div>
                <div class="col-md-2">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control form-control-admin" 
                           value="<?php echo $editCategory['sort_order'] ?? 0; ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Status</label>
                    <select name="status" class="form-select form-control-admin">
                        <option value="active" <?php echo ($editCategory['status'] ?? '') == 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo ($editCategory['status'] ?? '') == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-gold">
                        <i class="fas fa-save me-2"></i><?php echo $editCategory ? 'Update' : 'Save'; ?> Category
                    </button>
                    <?php if ($editCategory): ?>
                    <a href="/admin/categories.php" class="btn btn-outline-secondary ms-2">Cancel</a>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Categories List -->
<div class="content-card">
    <div class="card-header-custom">
        <h5>All Categories (<?php echo count($categories); ?>)</h5>
    </div>
    <div class="card-body-custom p-0">
        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th style="width: 40px;">#</th>
                        <th>Icon</th>
                        <th>Name (EN)</th>
                        <th>Name (UR)</th>
                        <th>Slug</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $cat): ?>
                    <tr>
                        <td><?php echo $cat['sort_order']; ?></td>
                        <td>
                            <div style="width: 36px; height: 36px; background: <?php echo $cat['color']; ?>; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas <?php echo $cat['icon']; ?> text-white" style="font-size: 14px;"></i>
                            </div>
                        </td>
                        <td><strong><?php echo Security::xssClean($cat['name_en']); ?></strong></td>
                        <td dir="rtl"><?php echo $cat['name_ur'] ? Security::xssClean($cat['name_ur']) : '-'; ?></td>
                        <td><code><?php echo $cat['slug']; ?></code></td>
                        <td>
                            <span class="status-badge status-<?php echo $cat['status'] == 'active' ? 'approved' : 'cancelled'; ?>">
                                <?php echo ucfirst($cat['status']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="?edit=<?php echo $cat['id']; ?>" class="btn-action btn-edit" title="Edit"><i class="fas fa-edit"></i></a>
                            <a href="/admin/case-details.php?category=<?php echo $cat['id']; ?>" class="btn-action btn-view" title="Manage Content"><i class="fas fa-file-alt"></i></a>
                            <a href="?delete=<?php echo $cat['id']; ?>" class="btn-action btn-delete" title="Delete" onclick="return confirm('Delete this category?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($categories)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">No categories found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/layout_footer.php'; ?>
