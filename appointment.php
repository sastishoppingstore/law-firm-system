<?php
/**
 * Appointment Booking Page
 * AJAX-based appointment booking system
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
$settings = new Settings();
$categoryModel = new Category();
$categories = $categoryModel->getActive();

// Pre-select case type if passed in URL
$selectedCase = isset($_GET['case']) ? intval($_GET['case']) : '';

$pageTitle = Language::get('book_appointment');
include __DIR__ . '/views/frontend/header.php';
?>

<!-- Breadcrumb -->
<section class="breadcrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="text-white mb-3" style="font-family: '<?php echo $isUrdu ? 'Noto Nastaliq Urdu' : 'Playfair Display'; ?>', serif;">
                    <?php echo Language::get('book_appointment_title'); ?>
                </h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a href="/"><?php echo Language::get('home'); ?></a></li>
                        <li class="breadcrumb-item active" style="color: #d4af37;"><?php echo Language::get('book_appointment'); ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Appointment Form -->
<section class="section-padding" style="background: #f8fafc;">
    <div class="container">
        <div class="row g-5">
            <!-- Form -->
            <div class="col-lg-8">
                <div class="appointment-form-wrapper">
                    <div class="d-flex align-items-center mb-4">
                        <div style="width: 60px; height: 60px; background: var(--gold-gradient); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                            <i class="fas fa-calendar-check text-white fa-lg"></i>
                        </div>
                        <div>
                            <h3 class="m-0" style="font-family: '<?php echo $isUrdu ? 'Noto Nastaliq Urdu' : 'Playfair Display'; ?>', serif;">
                                <?php echo Language::get('book_appointment_title'); ?>
                            </h3>
                            <p class="text-muted m-0"><?php echo $isUrdu ? 'ذیل میں اپنا کیس درج کریں' : 'Fill in your details below'; ?></p>
                        </div>
                    </div>
                    
                    <div id="appointmentAlert"></div>
                    
                    <form id="appointmentForm" method="POST">
                        <?php echo Security::csrfField(); ?>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label"><?php echo Language::get('your_name'); ?> *</label>
                                <input type="text" name="client_name" class="form-control" required
                                       placeholder="<?php echo $isUrdu ? 'اپنا مکمل نام درج کریں' : 'Enter your full name'; ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><?php echo Language::get('your_phone'); ?> *</label>
                                <input type="tel" name="client_phone" class="form-control" required 
                                       oninput="formatPhone(this)" maxlength="11"
                                       placeholder="03XXXXXXXXX">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><?php echo Language::get('your_email'); ?></label>
                                <input type="email" name="client_email" class="form-control"
                                       placeholder="<?php echo $isUrdu ? 'اپنا ای میل درج کریں' : 'Enter your email'; ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><?php echo Language::get('select_case_type'); ?> *</label>
                                <select name="case_type" class="form-select" required>
                                    <option value=""><?php echo $isUrdu ? 'کیس کی قسم منتخب کریں' : '-- Select Case Type --'; ?></option>
                                    <?php foreach ($categories as $cat): 
                                        $catName = $isUrdu && !empty($cat['name_ur']) ? $cat['name_ur'] : $cat['name_en'];
                                        $selected = $selectedCase == $cat['id'] ? 'selected' : '';
                                    ?>
                                    <option value="<?php echo $cat['id']; ?>" <?php echo $selected; ?>>
                                        <?php echo Security::xssClean($catName); ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><?php echo Language::get('preferred_date'); ?> *</label>
                                <input type="date" name="preferred_date" id="preferred_date" class="form-control" required
                                       min="<?php echo date('Y-m-d'); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><?php echo Language::get('preferred_time'); ?> *</label>
                                <select name="preferred_time" class="form-select" required>
                                    <option value=""><?php echo $isUrdu ? 'وقت منتخب کریں' : '-- Select Time --'; ?></option>
                                    <option value="09:00 AM">09:00 AM</option>
                                    <option value="10:00 AM">10:00 AM</option>
                                    <option value="11:00 AM">11:00 AM</option>
                                    <option value="12:00 PM">12:00 PM</option>
                                    <option value="01:00 PM">01:00 PM</option>
                                    <option value="02:00 PM">02:00 PM</option>
                                    <option value="03:00 PM">03:00 PM</option>
                                    <option value="04:00 PM">04:00 PM</option>
                                    <option value="05:00 PM">05:00 PM</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label"><?php echo Language::get('case_details'); ?></label>
                                <textarea name="notes" class="form-control" rows="4"
                                          placeholder="<?php echo $isUrdu ? 'اپنے کیس کی تفصیلات درج کریں...' : 'Describe your case details...'; ?>"></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn-submit">
                                    <i class="fas fa-calendar-check me-2"></i><?php echo Language::get('submit_booking'); ?>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Sidebar Info -->
            <div class="col-lg-4">
                <!-- Contact Info -->
                <div class="p-4 mb-4 bg-white rounded-4 shadow-sm">
                    <h5 class="mb-3" style="font-family: '<?php echo $isUrdu ? 'Noto Nastaliq Urdu' : 'Playfair Display'; ?>', serif;">
                        <?php echo $isUrdu ? 'رابطہ کی معلومات' : 'Contact Information'; ?>
                    </h5>
                    <ul class="list-unstyled m-0">
                        <li class="py-2 d-flex align-items-start">
                            <i class="fas fa-phone-alt me-3 mt-1" style="color: var(--secondary-color);"></i>
                            <span><?php echo $settings->get('contact_phone'); ?></span>
                        </li>
                        <li class="py-2 d-flex align-items-start">
                            <i class="fas fa-envelope me-3 mt-1" style="color: var(--secondary-color);"></i>
                            <span><?php echo $settings->get('contact_email'); ?></span>
                        </li>
                        <li class="py-2 d-flex align-items-start">
                            <i class="fab fa-whatsapp me-3 mt-1" style="color: #25d366;"></i>
                            <span><?php echo $settings->get('whatsapp_number'); ?></span>
                        </li>
                    </ul>
                </div>
                
                <!-- What to Expect -->
                <div class="p-4 mb-4" style="background: linear-gradient(135deg, #1a365d 0%, #2c5282 100%); border-radius: 16px; color: white;">
                    <h5 class="text-white mb-3">
                        <i class="fas fa-info-circle me-2" style="color: #d4af37;"></i>
                        <?php echo $isUrdu ? ' کیا توقع کریں' : 'What to Expect'; ?>
                    </h5>
                    <ul class="list-unstyled m-0">
                        <li class="py-2 d-flex align-items-start">
                            <i class="fas fa-check-circle me-3 mt-1" style="color: #d4af37;"></i>
                            <span class="text-white-50"><?php echo $isUrdu ? '24 گھنٹوں کے اندر تصدیقی کال' : 'Confirmation call within 24 hours'; ?></span>
                        </li>
                        <li class="py-2 d-flex align-items-start">
                            <i class="fas fa-check-circle me-3 mt-1" style="color: #d4af37;"></i>
                            <span class="text-white-50"><?php echo $isUrdu ? 'ماہر وکیل سے مشاورت' : 'Consultation with expert lawyer'; ?></span>
                        </li>
                        <li class="py-2 d-flex align-items-start">
                            <i class="fas fa-check-circle me-3 mt-1" style="color: #d4af37;"></i>
                            <span class="text-white-50"><?php echo $isUrdu ? 'کیس کا مفت ابتدائی جائزہ' : 'Free initial case evaluation'; ?></span>
                        </li>
                        <li class="py-2 d-flex align-items-start">
                            <i class="fas fa-check-circle me-3 mt-1" style="color: #d4af37;"></i>
                            <span class="text-white-50"><?php echo $isUrdu ? 'پوشیدہ چارجز نہیں' : 'No hidden charges'; ?></span>
                        </li>
                    </ul>
                </div>
                
                <!-- WhatsApp -->
                <?php $waNumber = preg_replace('/[^0-9]/', '', $settings->get('whatsapp_number')); ?>
                <a href="https://wa.me/<?php echo $waNumber; ?>?text=Hi, I want to book an appointment" 
                   target="_blank" class="btn w-100 py-3" style="background: #25d366; color: white; border-radius: 12px; font-weight: 600;">
                    <i class="fab fa-whatsapp me-2 fa-lg"></i><?php echo Language::get('whatsapp_us'); ?>
                </a>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/views/frontend/footer.php'; ?>
