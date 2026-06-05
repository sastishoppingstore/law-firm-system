<?php
/**
 * About Us Page
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/BaseModel.php';
require_once __DIR__ . '/includes/Security.php';
require_once __DIR__ . '/includes/Session.php';
require_once __DIR__ . '/includes/Language.php';
require_once __DIR__ . '/models/Settings.php';

Session::init();
Security::setSecureHeaders();

$isUrdu = Session::isUrdu();
$settings = new Settings();

$pageTitle = Language::get('about');
include __DIR__ . '/views/frontend/header.php';
?>

<!-- About Hero -->
<section class="about-hero">
    <div class="container">
        <h1 class="mb-3" style="font-family: '<?php echo $isUrdu ? 'Noto Nastaliq Urdu' : 'Playfair Display'; ?>', serif; font-size: 3rem;">
            <?php echo Language::get('about'); ?>
        </h1>
        <p class="text-white-50 fs-5 mb-0"><?php echo $isUrdu ? 'پاکستان کی اعلیٰ ترین قانونی فرم' : 'Pakistan\'s Premier Law Firm'; ?></p>
    </div>
</section>

<!-- About Content -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1505664194779-8beaceb93744?w=600&h=500&fit=crop" 
                     alt="About Us" class="about-image img-fluid">
            </div>
            <div class="col-lg-6">
                <h2 class="mb-4" style="font-family: '<?php echo $isUrdu ? 'Noto Nastaliq Urdu' : 'Playfair Display'; ?>', serif;">
                    <?php echo $isUrdu ? '25 سال سے قانونی خدمات میں سبقت' : '25 Years of Legal Excellence'; ?>
                </h2>
                <p class="text-muted" style="line-height: 1.9;">
                    <?php echo $isUrdu 
                        ? 'پاکستان لا ایسوسی ایٹس 1998 سے پاکستان بھر میں جامع قانونی خدمات فراہم کر رہی ہے۔ ہماری ٹیم تجربہ کار وکلاء پر مشتمل ہے جو ہر شعبے میں مہارت رکھتے ہیں۔ ہم اپنے کلائنٹس کو اعلیٰ ترین قانونی نمائندگی فراہم کرنے کے لیے پرعزم ہیں۔'
                        : 'Pakistan Law Associates has been providing comprehensive legal services across Pakistan since 1998. Our team comprises experienced lawyers who specialize in diverse practice areas. We are committed to providing the highest quality legal representation to our clients.';
                    ?>
                </p>
                <p class="text-muted" style="line-height: 1.9;">
                    <?php echo $isUrdu
                        ? 'ہمارا مشن ہر پاکستانی citizen کو قابلِ رسائی اور مؤثر قانونی مدد فراہم کرنا ہے۔ چاہے وہ ٹیکس کا معاملہ ہو، خاندانی تنازعہ، یا کارپوریٹ قانون، ہمارے ماہر وکلاء ہر قدم پر آپ کے ساتھ ہیں۔'
                        : 'Our mission is to provide accessible and effective legal assistance to every citizen of Pakistan. Whether it\'s a tax matter, family dispute, or corporate law, our expert lawyers are with you every step of the way.';
                    ?>
                </p>
                
                <div class="row g-3 mt-4">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <div style="width: 50px; height: 50px; background: var(--gold-gradient); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                                <i class="fas fa-award text-white"></i>
                            </div>
                            <div>
                                <h6 class="mb-0"><?php echo $isUrdu ? 'اعلیٰ ترین ایوارڈ' : 'Top Rated'; ?></h6>
                                <small class="text-muted"><?php echo $isUrdu ? 'پاکستان بھر میں' : 'Across Pakistan'; ?></small>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <div style="width: 50px; height: 50px; background: var(--gold-gradient); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                                <i class="fas fa-users text-white"></i>
                            </div>
                            <div>
                                <h6 class="mb-0"><?php echo $isUrdu ? '50+ ماہر وکلاء' : '50+ Expert Lawyers'; ?></h6>
                                <small class="text-muted"><?php echo $isUrdu ? 'ہر شعبے میں' : 'All Practice Areas'; ?></small>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <div style="width: 50px; height: 50px; background: var(--gold-gradient); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                                <i class="fas fa-gavel text-white"></i>
                            </div>
                            <div>
                                <h6 class="mb-0"><?php echo $isUrdu ? '5000+ کیسز' : '5000+ Cases'; ?></h6>
                                <small class="text-muted"><?php echo $isUrdu ? 'کامیابی سے حل شدہ' : 'Successfully Resolved'; ?></small>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <div style="width: 50px; height: 50px; background: var(--gold-gradient); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                                <i class="fas fa-heart text-white"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">98% <?php echo $isUrdu ? 'کلائنٹ' : 'Clients'; ?></h6>
                                <small class="text-muted"><?php echo Language::get('client_satisfaction'); ?></small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision -->
<section class="section-padding" style="background: #f8fafc;">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="p-5 bg-white rounded-4 shadow-sm h-100">
                    <div style="width: 60px; height: 60px; background: var(--gold-gradient); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                        <i class="fas fa-bullseye text-white fa-lg"></i>
                    </div>
                    <h4 class="mb-3" style="font-family: '<?php echo $isUrdu ? 'Noto Nastaliq Urdu' : 'Playfair Display'; ?>', serif;">
                        <?php echo $isUrdu ? 'ہمارا مقصد' : 'Our Mission'; ?>
                    </h4>
                    <p class="text-muted mb-0" style="line-height: 1.9;">
                        <?php echo $isUrdu
                            ? 'ہر پاکستانی کو معیاری اور قابلِ رسائی قانونی خدمات فراہم کرنا۔ ہم انصاف کی فراہمی میں شفافیت، ایمانداری، اور پیشہ ورانہ روش اپناتے ہوئے معاشرے میں قانونی شعور پیدا کرنا چاہتے ہیں۔'
                            : 'To provide quality and accessible legal services to every Pakistani. We aim to create legal awareness in society while maintaining transparency, integrity, and professionalism in the delivery of justice.';
                        ?>
                    </p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="p-5 bg-white rounded-4 shadow-sm h-100">
                    <div style="width: 60px; height: 60px; background: var(--gold-gradient); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                        <i class="fas fa-eye text-white fa-lg"></i>
                    </div>
                    <h4 class="mb-3" style="font-family: '<?php echo $isUrdu ? 'Noto Nastaliq Urdu' : 'Playfair Display'; ?>', serif;">
                        <?php echo $isUrdu ? 'ہمارا وژن' : 'Our Vision'; ?>
                    </h4>
                    <p class="text-muted mb-0" style="line-height: 1.9;">
                        <?php echo $isUrdu
                            ? 'پاکستان کا سب سے قابلِ اعتماد اور جدید ترین لا فرم بننا جہاں ہر شہری کو انصاف بغیر کسی امتیاز کے میسر ہو۔ ہم قانونی شعبے میں انقلاب لانا چاہتے ہیں۔'
                            : 'To become Pakistan\'s most trusted and modern law firm where every citizen has access to justice without any discrimination. We want to bring a revolution in the legal sector.';
                        ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Team -->
<section class="section-padding">
    <div class="container">
        <div class="section-title">
            <h2 style="font-family: '<?php echo $isUrdu ? 'Noto Nastaliq Urdu' : 'Playfair Display'; ?>', serif;">
                <?php echo $isUrdu ? 'ہمارا ماہر وکلاء کی ٹیم' : 'Our Expert Legal Team'; ?>
            </h2>
            <div class="title-line"></div>
            <p><?php echo $isUrdu ? 'ماہر وکلاء جو آپ کے حق میں لڑتے ہیں' : 'Expert lawyers who fight for your rights'; ?></p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="team-card">
                    <div style="height: 280px; background: linear-gradient(135deg, #1a365d 0%, #2c5282 100%); display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-user-tie fa-4x text-white-50"></i>
                    </div>
                    <div class="team-info">
                        <h5><?php echo $isUrdu ? ' justice (ر) حسن احمد' : 'Justice (R) Hassan Ahmad'; ?></h5>
                        <p class="mb-2"><?php echo $isUrdu ? 'سینئر وکیل' : 'Senior Partner'; ?></p>
                        <small class="text-muted"><?php echo Language::get('constitutional_law'); ?> & <?php echo Language::get('criminal_law'); ?></small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="team-card">
                    <div style="height: 280px; background: linear-gradient(135deg, #702459 0%, #97266d 100%); display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-user-tie fa-4x text-white-50"></i>
                    </div>
                    <div class="team-info">
                        <h5><?php echo $isUrdu ? 'ڈاکٹر عائشہ ملک' : 'Dr. Ayesha Malik'; ?></h5>
                        <p class="mb-2"><?php echo $isUrdu ? 'مینیجنگ پارٹنر' : 'Managing Partner'; ?></p>
                        <small class="text-muted"><?php echo Language::get('family_law'); ?> & <?php echo Language::get('corporate_law'); ?></small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="team-card">
                    <div style="height: 280px; background: linear-gradient(135deg, #744210 0%, #975a16 100%); display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-user-tie fa-4x text-white-50"></i>
                    </div>
                    <div class="team-info">
                        <h5><?php echo $isUrdu ? 'عمر فاروق' : 'Omar Farooq'; ?></h5>
                        <p class="mb-2"><?php echo $isUrdu ? 'پارٹنر' : 'Partner'; ?></p>
                        <small class="text-muted"><?php echo Language::get('tax_law'); ?> & <?php echo Language::get('banking_law'); ?></small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="team-card">
                    <div style="height: 280px; background: linear-gradient(135deg, #234e52 0%, #2c7a7b 100%); display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-user-tie fa-4x text-white-50"></i>
                    </div>
                    <div class="team-info">
                        <h5><?php echo $isUrdu ? 'سارہ حسین' : 'Sarah Hussain'; ?></h5>
                        <p class="mb-2"><?php echo $isUrdu ? 'ایسوسی ایٹ' : 'Associate'; ?></p>
                        <small class="text-muted"><?php echo Language::get('property_law'); ?> & <?php echo Language::get('civil_law'); ?></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/views/frontend/footer.php'; ?>
