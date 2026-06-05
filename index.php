<?php
/**
 * Homepage - Pakistan Law Associates
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/Security.php';
require_once __DIR__ . '/includes/Session.php';
require_once __DIR__ . '/includes/Language.php';
require_once __DIR__ . '/models/BaseModel.php';
require_once __DIR__ . '/models/Category.php';
require_once __DIR__ . '/models/CaseDetail.php';
require_once __DIR__ . '/models/Settings.php';

Session::init();
Security::setSecureHeaders();

$isUrdu = Session::isUrdu();
$settings = new Settings();
$categoryModel = new Category();
$caseDetailModel = new CaseDetail();

// Get active categories
$categories = $categoryModel->getActive();
$popularCases = $caseDetailModel->getPopular(6);

$pageTitle = Language::get('home');
include __DIR__ . '/views/frontend/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hero-content">
                    <div class="hero-badge">
                        <i class="fas fa-star me-2"></i>
                        <?php echo $isUrdu ? 'پاکستان کا سب سے بڑا لا فرم' : 'Pakistan\'s Premier Law Firm Since 1998'; ?>
                    </div>
                    <h1 class="hero-title" style="font-family: '<?php echo $isUrdu ? 'Noto Nastaliq Urdu' : 'Playfair Display'; ?>', serif;">
                        <?php echo Language::get('hero_title'); ?>
                    </h1>
                    <p class="hero-subtitle">
                        <?php echo Language::get('hero_description'); ?>
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="/appointment.php" class="btn btn-lg px-4 py-3" style="background: var(--gold-gradient); color: white; border: none; border-radius: 50px; font-weight: 600;">
                            <i class="fas fa-calendar-check me-2"></i><?php echo Language::get('book_appointment'); ?>
                        </a>
                        <a href="/services.php" class="btn btn-lg px-4 py-3 btn-outline-light" style="border-radius: 50px; font-weight: 600;">
                            <i class="fas fa-list me-2"></i><?php echo Language::get('our_services'); ?>
                        </a>
                    </div>
                    
                    <!-- Stats -->
                    <div class="d-flex gap-5 mt-5">
                        <div>
                            <h3 style="color: #d4af37; font-weight: 700; font-size: 2rem;">25+</h3>
                            <p class="text-white-50 mb-0"><?php echo Language::get('years_experience'); ?></p>
                        </div>
                        <div>
                            <h3 style="color: #d4af37; font-weight: 700; font-size: 2rem;">30+</h3>
                            <p class="text-white-50 mb-0"><?php echo Language::get('practice_areas'); ?></p>
                        </div>
                        <div>
                            <h3 style="color: #d4af37; font-weight: 700; font-size: 2rem;">5000+</h3>
                            <p class="text-white-50 mb-0"><?php echo Language::get('cases_won'); ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block">
                <div class="hero-image-wrapper text-center">
                    <img src="https://images.unsplash.com/photo-1589829545856-d10d557cf95f?w=600&h=500&fit=crop" 
                         alt="Law Firm" class="hero-image img-fluid" style="max-height: 450px; object-fit: cover;">
                    <div class="hero-stats">
                        <div class="stat-item text-center">
                            <h4>98%</h4>
                            <p><?php echo Language::get('client_satisfaction'); ?></p>
                        </div>
                        <div class="stat-item text-center">
                            <h4>50+</h4>
                            <p><?php echo Language::get('expert_lawyers'); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="section-padding" style="background: #f8fafc;">
    <div class="container">
        <div class="section-title">
            <h2 style="font-family: '<?php echo $isUrdu ? 'Noto Nastaliq Urdu' : 'Playfair Display'; ?>', serif;">
                <?php echo Language::get('why_choose_us'); ?>
            </h2>
            <div class="title-line"></div>
        </div>
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto">
                        <i class="fas fa-award"></i>
                    </div>
                    <h5><?php echo $isUrdu ? '25+ سال کا تجربہ' : '25+ Years Experience'; ?></h5>
                    <p class="text-muted"><?php echo $isUrdu ? 'ہماری مہارت آپ کی کامیابی کا ضامن ہے۔' : 'Decades of legal excellence serving clients across Pakistan.'; ?></p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h5><?php echo $isUrdu ? 'ماہر وکلاء' : 'Expert Lawyers'; ?></h5>
                    <p class="text-muted"><?php echo $isUrdu ? 'ہر شعبے میں ماہر وکلاء کی ٹیم۔' : 'Team of highly qualified lawyers specializing in diverse practice areas.'; ?></p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h5><?php echo $isUrdu ? 'ذاتی توجہ' : 'Personalized Attention'; ?></h5>
                    <p class="text-muted"><?php echo $isUrdu ? 'ہر کلائنٹ کو انفرادی توجہ دی جاتی ہے۔' : 'Every client receives dedicated and personalized legal attention.'; ?></p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h5><?php echo $isUrdu ? '24/7 دستیابی' : '24/7 Availability'; ?></h5>
                    <p class="text-muted"><?php echo $isUrdu ? 'ہر وقت قانونی مشاورت کے لیے دستیاب۔' : 'Round the clock legal support for all your urgent matters.'; ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="section-padding">
    <div class="container">
        <div class="section-title">
            <h2 style="font-family: '<?php echo $isUrdu ? 'Noto Nastaliq Urdu' : 'Playfair Display'; ?>', serif;">
                <?php echo Language::get('practice_areas'); ?>
            </h2>
            <div class="title-line"></div>
            <p><?php echo Language::get('practice_areas_desc'); ?></p>
        </div>
        
        <div class="row g-4">
            <?php 
            $displayed = array_slice($categories, 0, 8);
            foreach ($displayed as $cat): 
                $name = $isUrdu && !empty($cat['name_ur']) ? $cat['name_ur'] : $cat['name_en'];
                $desc = $isUrdu && !empty($cat['description_ur']) ? $cat['description_ur'] : $cat['description_en'];
            ?>
            <div class="col-lg-3 col-md-6">
                <div class="service-card">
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
        
        <div class="text-center mt-5">
            <a href="/services.php" class="btn btn-lg px-5" style="background: var(--gold-gradient); color: white; border: none; border-radius: 50px; font-weight: 600;">
                <?php echo Language::get('all_services'); ?> <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Process Section -->
<section class="section-padding" style="background: linear-gradient(135deg, #1a365d 0%, #2c5282 100%); color: white;">
    <div class="container">
        <div class="section-title">
            <h2 class="text-white" style="font-family: '<?php echo $isUrdu ? 'Noto Nastaliq Urdu' : 'Playfair Display'; ?>', serif;">
                <?php echo $isUrdu ? 'ہمارا عمل' : 'Our Process'; ?>
            </h2>
            <div class="title-line" style="background: var(--gold-gradient);"></div>
            <p class="text-white-50"><?php echo $isUrdu ? 'اپنے کیس کو سنبھالنے کے لیے ہمارا آسان 4 مرحلہ عمل' : 'Our simple 4-step process to handle your case'; ?></p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="text-center p-4" style="background: rgba(255,255,255,0.05); border-radius: 16px; border: 1px solid rgba(255,255,255,0.1);">
                    <div style="width: 70px; height: 70px; background: var(--gold-gradient); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 24px; color: white; font-weight: 700;">01</div>
                    <h5 class="text-white mb-3"><?php echo $isUrdu ? 'مشاورت' : 'Consultation'; ?></h5>
                    <p class="text-white-50 mb-0"><?php echo $isUrdu ? 'مفت ابتدائی مشاورت جس میں آپ کے کیس کا جائزہ لیا جاتا ہے۔' : 'Free initial consultation to understand your case and requirements.'; ?></p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="text-center p-4" style="background: rgba(255,255,255,0.05); border-radius: 16px; border: 1px solid rgba(255,255,255,0.1);">
                    <div style="width: 70px; height: 70px; background: var(--gold-gradient); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 24px; color: white; font-weight: 700;">02</div>
                    <h5 class="text-white mb-3"><?php echo $isUrdu ? 'کیس کا جائزہ' : 'Case Analysis'; ?></h5>
                    <p class="text-white-50 mb-0"><?php echo $isUrdu ? 'آپ کے کیس کی گہرائی سے تحقیق اور تجزیہ۔' : 'Thorough research and analysis of your case details and evidence.'; ?></p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="text-center p-4" style="background: rgba(255,255,255,0.05); border-radius: 16px; border: 1px solid rgba(255,255,255,0.1);">
                    <div style="width: 70px; height: 70px; background: var(--gold-gradient); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 24px; color: white; font-weight: 700;">03</div>
                    <h5 class="text-white mb-3"><?php echo $isUrdu ? 'قانونی کارروائی' : 'Legal Action'; ?></h5>
                    <p class="text-white-50 mb-0"><?php echo $isUrdu ? 'پیشہ ورانہ قانونی نمائندگی اور عدالتی کارروائی۔' : 'Professional legal representation and court proceedings.'; ?></p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="text-center p-4" style="background: rgba(255,255,255,0.05); border-radius: 16px; border: 1px solid rgba(255,255,255,0.1);">
                    <div style="width: 70px; height: 70px; background: var(--gold-gradient); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 24px; color: white; font-weight: 700;">04</div>
                    <h5 class="text-white mb-3"><?php echo $isUrdu ? 'حل' : 'Resolution'; ?></h5>
                    <p class="text-white-50 mb-0"><?php echo $isUrdu ? 'آپ کے حق میں کامیاب نتیجہ اور حل۔' : 'Successful outcome and resolution in your favor.'; ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="section-padding" style="background: #f8fafc;">
    <div class="container">
        <div class="section-title">
            <h2 style="font-family: '<?php echo $isUrdu ? 'Noto Nastaliq Urdu' : 'Playfair Display'; ?>', serif;">
                <?php echo $isUrdu ? 'ہمارے کلائنٹس کیا کہتے ہیں' : 'What Our Clients Say'; ?>
            </h2>
            <div class="title-line"></div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="p-4 bg-white rounded-4 shadow-sm">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 50px; height: 50px; background: var(--gold-gradient); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">AK</div>
                        <div class="ms-3">
                            <h6 class="mb-0"><?php echo $isUrdu ? 'احمد خان' : 'Ahmad Khan'; ?></h6>
                            <small class="text-muted"><?php echo Language::get('tax_law'); ?> <?php echo $isUrdu ? 'کلائنٹ' : 'Client'; ?></small>
                        </div>
                    </div>
                    <p class="text-muted mb-0"><?php echo $isUrdu ? 'بہت ہی پیشہ ورانہ خدمات۔ میرا ٹیکس کا کیس بہت جلد حل ہو گیا۔' : 'Excellent professional service. My tax case was resolved quickly and efficiently.'; ?></p>
                    <div class="mt-2">
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="p-4 bg-white rounded-4 shadow-sm">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 50px; height: 50px; background: var(--gold-gradient); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">SA</div>
                        <div class="ms-3">
                            <h6 class="mb-0"><?php echo $isUrdu ? 'سعید احمد' : 'Saeed Ahmad'; ?></h6>
                            <small class="text-muted"><?php echo Language::get('family_law'); ?> <?php echo $isUrdu ? 'کلائنٹ' : 'Client'; ?></small>
                        </div>
                    </div>
                    <p class="text-muted mb-0"><?php echo $isUrdu ? 'خاندانی معاملے میں بہت مدد ملی۔ وکلاء بہت مہربان اور ماہر ہیں۔' : 'Got great help with family matters. The lawyers are very kind and expert.'; ?></p>
                    <div class="mt-2">
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="p-4 bg-white rounded-4 shadow-sm">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 50px; height: 50px; background: var(--gold-gradient); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">FR</div>
                        <div class="ms-3">
                            <h6 class="mb-0"><?php echo $isUrdu ? 'فاطمہ رحمان' : 'Fatima Rehman'; ?></h6>
                            <small class="text-muted"><?php echo Language::get('property_law'); ?> <?php echo $isUrdu ? 'کلائنٹ' : 'Client'; ?></small>
                        </div>
                    </div>
                    <p class="text-muted mb-0"><?php echo $isUrdu ? 'جائیداد کے تنازعے میں بہت اچھی قانونی مدد ملی۔ مشکور ہوں۔' : 'Received excellent legal help in property dispute. Very grateful.'; ?></p>
                    <div class="mt-2">
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/views/frontend/footer.php'; ?>
