<?php
/**
 * Services Page - All Case Categories
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/BaseModel.php';
require_once __DIR__ . '/includes/Security.php';
require_once __DIR__ . '/includes/Session.php';
require_once __DIR__ . '/includes/Language.php';
require_once __DIR__ . '/models/Category.php';
require_once __DIR__ . '/models/Settings.php';

Session::init();
Security::setSecureHeaders();

$isUrdu = Session::isUrdu();
$categoryModel = new Category();
$categories = $categoryModel->getActive();

$pageTitle = Language::get('services');
include __DIR__ . '/views/frontend/header.php';
?>

<!-- Breadcrumb -->
<section class="breadcrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="text-white mb-3" style="font-family: '<?php echo $isUrdu ? 'Noto Nastaliq Urdu' : 'Playfair Display'; ?>', serif;">
                    <?php echo Language::get('practice_areas'); ?>
                </h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a href="/"><?php echo Language::get('home'); ?></a></li>
                        <li class="breadcrumb-item active" style="color: #d4af37;"><?php echo Language::get('services'); ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Services Grid -->
<section class="section-padding" style="background: #f8fafc;">
    <div class="container">
        <div class="section-title">
            <h2 style="font-family: '<?php echo $isUrdu ? 'Noto Nastaliq Urdu' : 'Playfair Display'; ?>', serif;">
                <?php echo $isUrdu ? 'ہماری قانونی خدمات' : 'Our Legal Services'; ?>
            </h2>
            <div class="title-line"></div>
            <p><?php echo Language::get('practice_areas_desc'); ?></p>
        </div>
        
        <!-- Search -->
        <div class="row mb-5">
            <div class="col-lg-6 mx-auto">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0" style="border-radius: 12px 0 0 12px;">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input type="text" id="serviceSearch" class="form-control border-start-0" 
                           placeholder="<?php echo $isUrdu ? 'خدمات تلاش کریں...' : 'Search services...'; ?>"
                           style="border-radius: 0 12px 12px 0; padding: 14px;">
                </div>
            </div>
        </div>
        
        <!-- Services Grid -->
        <div class="row g-4" id="servicesGrid">
            <?php foreach ($categories as $cat): 
                $name = $isUrdu && !empty($cat['name_ur']) ? $cat['name_ur'] : $cat['name_en'];
                $desc = $isUrdu && !empty($cat['description_ur']) ? $cat['description_ur'] : $cat['description_en'];
            ?>
            <div class="col-lg-3 col-md-4 col-sm-6 service-item">
                <div class="service-card h-100">
                    <div class="service-icon" style="background: <?php echo $cat['color']; ?>;">
                        <i class="fas <?php echo $cat['icon']; ?>"></i>
                    </div>
                    <h4><?php echo Security::xssClean($name); ?></h4>
                    <p><?php echo Security::xssClean($desc); ?></p>
                    <a href="/case.php?slug=<?php echo $cat['slug']; ?>" class="read-more">
                        <?php echo Language::get('view_details'); ?> <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <?php if (empty($categories)): ?>
        <div class="text-center py-5">
            <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
            <p class="text-muted"><?php echo $isUrdu ? 'کوئی کیٹیگری نہیں ملی۔' : 'No categories found.'; ?></p>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- CTA Section -->
<section class="section-padding" style="background: linear-gradient(135deg, #1a365d 0%, #2c5282 100%);">
    <div class="container text-center">
        <h2 class="text-white mb-4" style="font-family: '<?php echo $isUrdu ? 'Noto Nastaliq Urdu' : 'Playfair Display'; ?>', serif;">
            <?php echo $isUrdu ? 'قانونی مدد درکار ہے؟' : 'Need Legal Assistance?'; ?>
        </h2>
        <p class="text-white-50 mb-4 fs-5"><?php echo $isUrdu ? 'آج ہی اپنی ملاقات بک کریں اور ہمارے ماہر وکلاء سے مشاورت حاصل کریں۔' : 'Book your appointment today and consult with our expert lawyers.'; ?></p>
        <a href="/appointment.php" class="btn btn-lg px-5" style="background: var(--gold-gradient); color: white; border: none; border-radius: 50px; font-weight: 600;">
            <i class="fas fa-calendar-check me-2"></i><?php echo Language::get('book_appointment'); ?>
        </a>
    </div>
</section>

<script>
// Search functionality
document.getElementById('serviceSearch')?.addEventListener('input', function() {
    const search = this.value.toLowerCase();
    document.querySelectorAll('.service-item').forEach(item => {
        const text = item.textContent.toLowerCase();
        item.style.display = text.includes(search) ? '' : 'none';
    });
});
</script>

<?php include __DIR__ . '/views/frontend/footer.php'; ?>
