<?php
/**
 * Admin - Manage Case Details (Urdu/English Content)
 */
$pageTitle = 'Case Details';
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

// Get category filter
$categoryId = intval($_GET['category'] ?? 0);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfToken = $_POST['csrf_token'] ?? '';
    
    if (!Security::validateToken($csrfToken)) {
        Session::setFlash('danger', 'Invalid security token.');
    } else {
        $id = intval($_POST['id'] ?? 0);
        $catId = intval($_POST['category_id'] ?? 0);
        
        // Process FAQs
        $faqQuestions = $_POST['faq_questions'] ?? [];
        $faqAnswers = $_POST['faq_answers'] ?? [];
        $faqs = [];
        for ($i = 0; $i < count($faqQuestions); $i++) {
            if (!empty($faqQuestions[$i])) {
                $faqs[] = ['q' => $faqQuestions[$i], 'a' => $faqAnswers[$i] ?? ''];
            }
        }
        
        // Process steps
        $steps = array_filter($_POST['process_steps'] ?? []);
        $stepsUrdu = array_filter($_POST['process_steps_ur'] ?? []);
        
        // Process documents
        $docs = array_filter($_POST['required_docs'] ?? []);
        $docsUrdu = array_filter($_POST['required_docs_ur'] ?? []);
        
        $data = [
            'category_id' => $catId,
            'title_en' => Security::sanitize($_POST['title_en'] ?? '', 'string'),
            'title_ur' => $_POST['title_ur'] ?? '',
            'content_en' => Security::sanitize($_POST['content_en'] ?? '', 'html'),
            'content_ur' => $_POST['content_ur'] ?? '',
            'process_steps_en' => json_encode(array_values($steps)),
            'process_steps_ur' => json_encode(array_values($stepsUrdu)),
            'required_documents_en' => json_encode(array_values($docs)),
            'required_documents_ur' => json_encode(array_values($docsUrdu)),
            'faq_en' => json_encode($faqs),
            'status' => Security::sanitize($_POST['status'] ?? 'active', 'string')
        ];        
        if ($id > 0) {
            $caseDetailModel->update($id, $data);
            Session::setFlash('success', 'Case details updated successfully.');
        } else {
            $caseDetailModel->create($data);
            Session::setFlash('success', 'Case details created successfully.');
        }
    }
    
    header('Location: /admin/case-details.php' . ($categoryId ? '?category=' . $categoryId : ''));
    exit;
}

$categories = $categoryModel->getActive();

// Get case detail for selected category
$caseDetail = null;
if ($categoryId) {
    $caseDetail = $caseDetailModel->getByCategory($categoryId);
    if (!$caseDetail) {
        // Create default
        $cat = $categoryModel->find($categoryId);
        if ($cat) {
            $caseDetailModel->seedForCategory($categoryId, $cat['name_en']);
            $caseDetail = $caseDetailModel->getByCategory($categoryId);
        }
    }
}

// Parse data for form
$faqs = $caseDetail ? $caseDetailModel->parseFAQ($caseDetail['faq_en'] ?? '') : [];
$steps = $caseDetail ? $caseDetailModel->parseSteps($caseDetail['process_steps_en'] ?? '[]') : [];
$stepsUrdu = $caseDetail ? $caseDetailModel->parseSteps($caseDetail['process_steps_ur'] ?? '[]') : [];
$docs = $caseDetail ? $caseDetailModel->parseSteps($caseDetail['required_documents_en'] ?? '[]') : [];
$docsUrdu = $caseDetail ? $caseDetailModel->parseSteps($caseDetail['required_documents_ur'] ?? '[]') : [];
?>

<!-- Category Selector -->
<div class="content-card mb-4">
    <div class="card-body-custom">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-6">
                <label class="form-label" style="font-size: 13px; font-weight: 500;">Select Category to Edit</label>
                <select name="category" class="form-select form-control-admin" onchange="this.form.submit()">
                    <option value="">-- Select Category --</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php echo $categoryId == $cat['id'] ? 'selected' : ''; ?>>
                        <?php echo Security::xssClean($cat['name_en']); ?> (<?php echo Security::xssClean($cat['name_ur'] ?? ''); ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <a href="/admin/categories.php" class="btn btn-outline-primary">
                    <i class="fas fa-folder-open me-2"></i>Manage Categories
                </a>
            </div>
        </form>
    </div>
</div>

<?php if ($categoryId && $caseDetail): ?>
<!-- Edit Form -->
<div class="content-card">
    <div class="card-header-custom">
        <h5>Edit Content: <?php echo Security::xssClean($caseDetail['name_en'] ?? ''); ?></h5>
    </div>
    <div class="card-body-custom">
        <form method="POST">
            <?php echo Security::csrfField(); ?>
            <input type="hidden" name="id" value="<?php echo $caseDetail['id'] ?? 0; ?>">
            <input type="hidden" name="category_id" value="<?php echo $categoryId; ?>">
            
            <!-- Titles -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Title (English) *</label>
                    <input type="text" name="title_en" class="form-control form-control-admin" required
                           value="<?php echo Security::xssClean($caseDetail['title_en'] ?? ''); ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Title (Urdu)</label>
                    <input type="text" name="title_ur" class="form-control form-control-admin" dir="rtl"
                           value="<?php echo $caseDetail['title_ur'] ?? ''; ?>">
                </div>
            </div>
            
            <!-- Content -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Content (English) *</label>
                    <textarea name="content_en" class="form-control form-control-admin" rows="6" required><?php echo Security::xssClean($caseDetail['content_en'] ?? ''); ?></textarea>
                    <small class="text-muted">HTML tags allowed: &lt;p&gt;, &lt;br&gt;, &lt;strong&gt;, &lt;em&gt;, &lt;ul&gt;, &lt;li&gt;</small>
                </div>
                <div class="col-md-6">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Content (Urdu)</label>
                    <textarea name="content_ur" class="form-control form-control-admin" rows="6" dir="rtl"><?php echo $caseDetail['content_ur'] ?? ''; ?></textarea>
                </div>
            </div>
            
            <!-- Process Steps -->
            <h6 class="mb-3" style="color: var(--primary-color); font-weight: 600;">
                <i class="fas fa-tasks me-2" style="color: var(--secondary-color);"></i>Process Steps
            </h6>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label" style="font-size: 13px;">Steps (English) - One per line</label>
                    <textarea name="process_steps[]" class="form-control form-control-admin" rows="5" placeholder="Step 1&#10;Step 2&#10;Step 3"><?php echo implode("\n", $steps); ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label" style="font-size: 13px;">Steps (Urdu) - One per line</label>
                    <textarea name="process_steps_ur[]" class="form-control form-control-admin" rows="5" dir="rtl" placeholder="مرحلہ 1&#10;مرحلہ 2"><?php echo implode("\n", $stepsUrdu); ?></textarea>
                </div>
            </div>
            
            <!-- Required Documents -->
            <h6 class="mb-3" style="color: var(--primary-color); font-weight: 600;">
                <i class="fas fa-file-alt me-2" style="color: var(--secondary-color);"></i>Required Documents
            </h6>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label" style="font-size: 13px;">Documents (English) - One per line</label>
                    <textarea name="required_docs[]" class="form-control form-control-admin" rows="5" placeholder="Document 1&#10;Document 2"><?php echo implode("\n", $docs); ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label" style="font-size: 13px;">Documents (Urdu) - One per line</label>
                    <textarea name="required_docs_ur[]" class="form-control form-control-admin" rows="5" dir="rtl" placeholder="دستاویز 1&#10;دستاویز 2"><?php echo implode("\n", $docsUrdu); ?></textarea>
                </div>
            </div>
            
            <!-- FAQs -->
            <h6 class="mb-3" style="color: var(--primary-color); font-weight: 600;">
                <i class="fas fa-question-circle me-2" style="color: var(--secondary-color);"></i>FAQs
            </h6>
            <div id="faqContainer">
                <?php foreach ($faqs as $i => $faq): ?>
                <div class="row g-3 mb-3 faq-row">
                    <div class="col-md-5">
                        <input type="text" name="faq_questions[]" class="form-control form-control-admin" placeholder="Question" 
                               value="<?php echo Security::xssClean($faq['q'] ?? ''); ?>">
                    </div>
                    <div class="col-md-5">
                        <input type="text" name="faq_answers[]" class="form-control form-control-admin" placeholder="Answer" 
                               value="<?php echo Security::xssClean($faq['a'] ?? ''); ?>">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('.faq-row').remove()">
                            <i class="fas fa-trash"></i> Remove
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="btn btn-outline-primary btn-sm mb-4" onclick="addFAQ()">
                <i class="fas fa-plus me-1"></i>Add FAQ
            </button>
            
            <!-- Status -->
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Status</label>
                    <select name="status" class="form-select form-control-admin">
                        <option value="active" <?php echo ($caseDetail['status'] ?? '') == 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo ($caseDetail['status'] ?? '') == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
            </div>
            
            <button type="submit" class="btn btn-gold btn-lg">
                <i class="fas fa-save me-2"></i>Save Changes
            </button>
        </form>
    </div>
</div>

<script>
function addFAQ() {
    const container = document.getElementById('faqContainer');
    const row = document.createElement('div');
    row.className = 'row g-3 mb-3 faq-row';
    row.innerHTML = `
        <div class="col-md-5">
            <input type="text" name="faq_questions[]" class="form-control form-control-admin" placeholder="Question">
        </div>
        <div class="col-md-5">
            <input type="text" name="faq_answers[]" class="form-control form-control-admin" placeholder="Answer">
        </div>
        <div class="col-md-2">
            <button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('.faq-row').remove()">
                <i class="fas fa-trash"></i> Remove
            </button>
        </div>
    `;
    container.appendChild(row);
}
</script>

<?php elseif ($categoryId): ?>
<div class="alert alert-warning">
    <i class="fas fa-exclamation-triangle me-2"></i>Could not load case details for this category.
</div>
<?php else: ?>
<div class="content-card">
    <div class="card-body-custom text-center py-5">
        <i class="fas fa-arrow-up fa-2x text-muted mb-3"></i>
        <p class="text-muted">Please select a category from the dropdown above to edit its content.</p>
    </div>
</div>
<?php endif; ?>

<?php require __DIR__ . '/includes/layout_footer.php'; ?>
