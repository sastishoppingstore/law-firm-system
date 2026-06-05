<?php
/**
 * Case Detail Page
 * Shows detailed information about a specific case type
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/BaseModel.php';
require_once __DIR__ . '/includes/Security.php';
require_once __DIR__ . '/includes/Session.php';
require_once __DIR__ . '/includes/Language.php';
require_once __DIR__ . '/models/Category.php';
require_once __DIR__ . '/models/CaseDetail.php';
require_once __DIR__ . '/models/Settings.php';

Session::init();
Security::setSecureHeaders();

$isUrdu = Session::isUrdu();
$slug = $_GET['slug'] ?? '';

if (empty($slug)) {
    header('Location: /services.php');
    exit;
}

$categoryModel = new Category();
$caseDetailModel = new CaseDetail();

// Get category and detail
$category = $categoryModel->getBySlug($slug);
if (!$category) {
    header('Location: /services.php');
    exit;
}

$detail = $caseDetailModel->getBySlug($slug);

// If no detail exists, create default
if (!$detail) {
    $caseDetailModel->seedForCategory($category['id'], $category['name_en']);
    $detail = $caseDetailModel->getBySlug($slug);
}

// Increment views
if ($detail) {
    $caseDetailModel->incrementViews($detail['id']);
}

$name = $isUrdu && !empty($category['name_ur']) ? $category['name_ur'] : $category['name_en'];
$title = $isUrdu && !empty($detail['title_ur']) ? $detail['title_ur'] : ($detail['title_en'] ?? $name);
$content = $isUrdu && !empty($detail['content_ur']) ? $detail['content_ur'] : ($detail['content_en'] ?? '');

// Parse FAQs
$faqField = $isUrdu && !empty($detail['faq_ur']) ? $detail['faq_ur'] : ($detail['faq_en'] ?? '[]');
$faqs = $caseDetailModel->parseFAQ($faqField);

// Parse process steps
$stepsField = $isUrdu && !empty($detail['process_steps_ur']) ? $detail['process_steps_ur'] : ($detail['process_steps_en'] ?? '[]');
$steps = $caseDetailModel->parseSteps($stepsField);

// Parse required documents
$docsField = $isUrdu && !empty($detail['required_documents_ur']) ? $detail['required_documents_ur'] : ($detail['required_documents_en'] ?? '[]');
$documents = $caseDetailModel->parseSteps($docsField);

// Get related categories
$allCategories = $categoryModel->getActive();
$related = array_filter($allCategories, function($c) use ($category) {
    return $c['id'] != $category['id'];
});
$related = array_slice($related, 0, 4);

$pageTitle = $name;
include __DIR__ . '/views/frontend/header.php';
?>

<!-- Case Hero -->
<section class="case-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="/" class="text-white-50"><?php echo Language::get('home'); ?></a></li>
                        <li class="breadcrumb-item"><a href="/services.php" class="text-white-50"><?php echo Language::get('services'); ?></a></li>
                        <li class="breadcrumb-item active" style="color: #d4af37;"><?php echo Security::xssClean($name); ?></li>
                    </ol>
                </nav>
                <h1 style="font-family: '<?php echo $isUrdu ? 'Noto Nastaliq Urdu' : 'Playfair Display'; ?>', serif; font-size: 2.8rem;">
                    <?php echo Security::xssClean($name); ?>
                </h1>
                <p class="text-white-50 fs-5 mb-0">
                    <?php echo $isUrdu && !empty($category['description_ur']) ? Security::xssClean($category['description_ur']) : Security::xssClean($category['description_en']); ?>
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                <div style="width: 100px; height: 100px; background: rgba(255,255,255,0.1); border-radius: 20px; display: inline-flex; align-items: center; justify-content: center;">
                    <i class="fas <?php echo $category['icon']; ?> fa-3x" style="color: #d4af37;"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Case Content -->
<section class="section-padding" style="background: #f8fafc;">
    <div class="container">
        <div class="case-content">
            <div class="row g-5">
                <!-- Main Content -->
                <div class="col-lg-8">
                    <h3 style="font-family: '<?php echo $isUrdu ? 'Noto Nastaliq Urdu' : 'Playfair Display'; ?>', serif;">
                        <?php echo Security::xssClean($title); ?>
                    </h3>
                    <div class="mt-4" style="line-height: 1.9; color: #475569;">
                        <?php echo nl2br(Security::xssClean($content)); ?>
                    </div>
                    
                    <!-- Process Steps -->
                    <?php if (!empty($steps)): ?>
                    <div class="mt-5">
                        <h4 class="mb-4" style="font-family: '<?php echo $isUrdu ? 'Noto Nastaliq Urdu' : 'Playfair Display'; ?>', serif;">
                            <i class="fas fa-tasks me-2" style="color: var(--secondary-color);"></i>
                            <?php echo $isUrdu ? 'عمل کے مراحل' : 'Process Steps'; ?>
                        </h4>
                        <?php foreach ($steps as $index => $step): ?>
                        <div class="process-step">
                            <div class="step-number"><?php echo $index + 1; ?></div>
                            <div class="step-content">
                                <p class="mb-0"><?php echo Security::xssClean($step); ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Required Documents -->
                    <?php if (!empty($documents)): ?>
                    <div class="mt-5">
                        <h4 class="mb-4" style="font-family: '<?php echo $isUrdu ? 'Noto Nastaliq Urdu' : 'Playfair Display'; ?>', serif;">
                            <i class="fas fa-file-alt me-2" style="color: var(--secondary-color);"></i>
                            <?php echo $isUrdu ? 'ضروری دستاویزات' : 'Required Documents'; ?>
                        </h4>
                        <ul class="doc-list">
                            <?php foreach ($documents as $doc): ?>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <?php echo Security::xssClean($doc); ?>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                    
                    <!-- FAQs -->
                    <?php if (!empty($faqs)): ?>
                    <div class="mt-5">
                        <h4 class="mb-4" style="font-family: '<?php echo $isUrdu ? 'Noto Nastaliq Urdu' : 'Playfair Display'; ?>', serif;">
                            <i class="fas fa-question-circle me-2" style="color: var(--secondary-color);"></i>
                            <?php echo Language::get('related_faqs'); ?>
                        </h4>
                        <?php foreach ($faqs as $index => $faq): ?>
                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFAQ(this)">
                                <span><?php echo Security::xssClean($faq['q'] ?? ''); ?></span>
                                <i class="fas fa-chevron-down faq-icon" style="color: var(--secondary-color);"></i>
                            </div>
                            <div class="faq-answer" style="display: none;">
                                <?php echo Security::xssClean($faq['a'] ?? ''); ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Book Lawyer Card -->
                    <div class="p-4 mb-4" style="background: linear-gradient(135deg, #1a365d 0%, #2c5282 100%); border-radius: 16px; color: white;">
                        <h5 class="text-white mb-3"><?php echo Language::get('book_lawyer'); ?></h5>
                        <p class="text-white-50"><?php echo $isUrdu ? 'اس شعبے میں ماہر وکیل سے ملاقات بک کریں۔' : 'Book a consultation with an expert lawyer in this field.'; ?></p>
                        <a href="/appointment.php?case=<?php echo $category['id']; ?>" class="btn w-100" style="background: var(--gold-gradient); color: white; border: none; border-radius: 10px; font-weight: 600; padding: 12px;">
                            <i class="fas fa-calendar-check me-2"></i><?php echo Language::get('book_appointment'); ?>
                        </a>
                    </div>
                    
                    <!-- Related Services -->
                    <div class="p-4 bg-white rounded-4 shadow-sm">
                        <h5 class="mb-3" style="font-family: '<?php echo $isUrdu ? 'Noto Nastaliq Urdu' : 'Playfair Display'; ?>', serif;">
                            <?php echo $isUrdu ? 'متعلقہ خدمات' : 'Related Services'; ?>
                        </h5>
                        <ul class="list-unstyled m-0">
                            <?php foreach ($related as $rel): 
                                $relName = $isUrdu && !empty($rel['name_ur']) ? $rel['name_ur'] : $rel['name_en'];
                            ?>
                            <li class="py-2 border-bottom" style="border-color: #f1f5f9 !important;">
                                <a href="/case.php?slug=<?php echo $rel['slug']; ?>" class="text-decoration-none d-flex align-items-center">
                                    <i class="fas <?php echo $rel['icon']; ?> me-2" style="color: <?php echo $rel['color']; ?>; width: 20px;"></i>
                                    <?php echo Security::xssClean($relName); ?>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    
                    <!-- WhatsApp Contact -->
                    <div class="p-4 mt-4 bg-white rounded-4 shadow-sm text-center">
                        <i class="fab fa-whatsapp fa-3x mb-3" style="color: #25d366;"></i>
                        <h5 class="mb-2"><?php echo Language::get('whatsapp_us'); ?></h5>
                        <p class="text-muted mb-3"><?php echo $isUrdu ? 'فوری رابطے کے لیے واٹس ایپ کریں' : 'Contact us instantly via WhatsApp'; ?></p>
                        <?php 
                        $settings = new Settings();
                        $waNumber = preg_replace('/[^0-9]/', '', $settings->get('whatsapp_number'));
                        ?>
                        <a href="https://wa.me/<?php echo $waNumber; ?>?text=Hi, I need help with <?php echo urlencode($category['name_en']); ?>" 
                           target="_blank" class="btn w-100" style="background: #25d366; color: white; border-radius: 10px;">
                            <i class="fab fa-whatsapp me-2"></i><?php echo $isUrdu ? 'ابھی چیٹ کریں' : 'Chat Now'; ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function toggleFAQ(element) {
    const answer = element.nextElementSibling;
    const icon = element.querySelector('.faq-icon');
    if (answer.style.display === 'none' || answer.style.display === '') {
        answer.style.display = 'block';
        icon.classList.remove('fa-chevron-down');
        icon.classList.add('fa-chevron-up');
    } else {
        answer.style.display = 'none';
        icon.classList.remove('fa-chevron-up');
        icon.classList.add('fa-chevron-down');
    }
}
</script>

<?php include __DIR__ . '/views/frontend/footer.php'; ?>
