<?php
/**
 * Contact Us Page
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
$contact = $settings->getContactInfo();
$hours = $settings->getBusinessHours();

$pageTitle = Language::get('contact');
include __DIR__ . '/views/frontend/header.php';
?>

<!-- Breadcrumb -->
<section class="breadcrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="text-white mb-3" style="font-family: '<?php echo $isUrdu ? 'Noto Nastaliq Urdu' : 'Playfair Display'; ?>', serif;">
                    <?php echo Language::get('contact_us'); ?>
                </h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a href="/"><?php echo Language::get('home'); ?></a></li>
                        <li class="breadcrumb-item active" style="color: #d4af37;"><?php echo Language::get('contact'); ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Contact Info Cards -->
<section class="section-padding" style="background: #f8fafc;">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="contact-info-card">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h5><?php echo Language::get('address'); ?></h5>
                    <p class="text-muted mb-0"><?php echo $contact['address']; ?></p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="contact-info-card">
                    <div class="contact-icon">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <h5><?php echo Language::get('phone'); ?></h5>
                    <p class="text-muted mb-0"><?php echo $contact['phone']; ?></p>
                    <p class="text-muted mb-0"><?php echo $contact['phone2']; ?></p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="contact-info-card">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h5><?php echo Language::get('email'); ?></h5>
                    <p class="text-muted mb-0"><?php echo $contact['email']; ?></p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="contact-info-card">
                    <div class="contact-icon">
                        <i class="far fa-clock"></i>
                    </div>
                    <h5><?php echo $isUrdu ? 'اوقات کار' : 'Business Hours'; ?></h5>
                    <p class="text-muted mb-0"><?php echo $isUrdu ? 'پیر - جمعہ:' : 'Mon - Fri:'; ?> <?php echo $hours['monday_friday']; ?></p>
                    <p class="text-muted mb-0"><?php echo $isUrdu ? 'ہفتہ:' : 'Sat:'; ?> <?php echo $hours['saturday']; ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form & Map -->
<section class="section-padding">
    <div class="container">
        <div class="row g-5">
            <!-- Contact Form -->
            <div class="col-lg-7">
                <div class="contact-form-wrapper">
                    <h3 class="mb-4" style="font-family: '<?php echo $isUrdu ? 'Noto Nastaliq Urdu' : 'Playfair Display'; ?>', serif;">
                        <?php echo $isUrdu ? 'ہمیں پیغام بھیجیں' : 'Send Us a Message'; ?>
                    </h3>
                    
                    <div id="contactAlert"></div>
                    
                    <form id="contactForm" method="POST">
                        <?php echo Security::csrfField(); ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label"><?php echo Language::get('your_name'); ?> *</label>
                                <input type="text" name="name" class="form-control" required 
                                       placeholder="<?php echo $isUrdu ? 'اپنا نام درج کریں' : 'Enter your name'; ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><?php echo Language::get('your_email'); ?> *</label>
                                <input type="email" name="email" class="form-control" required
                                       placeholder="<?php echo $isUrdu ? 'اپنا ای میل درج کریں' : 'Enter your email'; ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><?php echo Language::get('your_phone'); ?></label>
                                <input type="tel" name="phone" class="form-control"
                                       placeholder="<?php echo $isUrdu ? 'فون نمبر' : 'Phone number'; ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><?php echo $isUrdu ? 'موضوع' : 'Subject'; ?> *</label>
                                <input type="text" name="subject" class="form-control" required
                                       placeholder="<?php echo $isUrdu ? 'موضوع درج کریں' : 'Enter subject'; ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label"><?php echo Language::get('your_message'); ?> *</label>
                                <textarea name="message" class="form-control" rows="5" required
                                          placeholder="<?php echo $isUrdu ? 'اپنا پیغام لکھیں...' : 'Write your message...'; ?>"></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn-submit">
                                    <i class="fas fa-paper-plane me-2"></i><?php echo Language::get('send_message'); ?>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Map & Quick Info -->
            <div class="col-lg-5">
                <!-- Map -->
                <div class="mb-4 rounded-4 overflow-hidden shadow-sm">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3400.0!2d74.3481!3d31.5497!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzHCsDMyJzU5LjAiTiA3NMKwMjAnNTMuMCJF!5e0!3m2!1sen!2s!4v1"
                        width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy">
                    </iframe>
                </div>
                
                <!-- Quick Contact -->
                <div class="p-4 rounded-4" style="background: linear-gradient(135deg, #1a365d 0%, #2c5282 100%); color: white;">
                    <h5 class="text-white mb-3">
                        <i class="fas fa-headset me-2" style="color: #d4af37;"></i>
                        <?php echo $isUrdu ? 'فوری رابطہ' : 'Quick Contact'; ?>
                    </h5>
                    <p class="text-white-50 mb-3"><?php echo $isUrdu ? 'فوری مدد کے لیے براہ راست رابطہ کریں۔' : 'Get in touch directly for immediate assistance.'; ?></p>
                    <a href="tel:<?php echo $contact['phone']; ?>" class="btn w-100 mb-2" style="background: rgba(255,255,255,0.1); color: white; border: 1px solid rgba(255,255,255,0.2); border-radius: 10px;">
                        <i class="fas fa-phone-alt me-2"></i><?php echo $contact['phone']; ?>
                    </a>
                    <?php 
                    $waNumber = preg_replace('/[^0-9]/', '', $settings->get('whatsapp_number'));
                    ?>
                    <a href="https://wa.me/<?php echo $waNumber; ?>" target="_blank" class="btn w-100" style="background: #25d366; color: white; border: none; border-radius: 10px;">
                        <i class="fab fa-whatsapp me-2"></i><?php echo Language::get('whatsapp_us'); ?>
                    </a>
                </div>
                
                <!-- Business Hours Detail -->
                <div class="p-4 mt-4 bg-white rounded-4 shadow-sm">
                    <h5 class="mb-3" style="font-family: '<?php echo $isUrdu ? 'Noto Nastaliq Urdu' : 'Playfair Display'; ?>', serif;">
                        <i class="far fa-clock me-2" style="color: var(--secondary-color);"></i>
                        <?php echo $isUrdu ? 'اوقات کار' : 'Business Hours'; ?>
                    </h5>
                    <ul class="list-unstyled m-0">
                        <li class="d-flex justify-content-between py-2 border-bottom" style="border-color: #f1f5f9 !important;">
                            <span><?php echo $isUrdu ? 'پیر - جمعہ' : 'Monday - Friday'; ?></span>
                            <strong><?php echo $hours['monday_friday']; ?></strong>
                        </li>
                        <li class="d-flex justify-content-between py-2 border-bottom" style="border-color: #f1f5f9 !important;">
                            <span><?php echo $isUrdu ? 'ہفتہ' : 'Saturday'; ?></span>
                            <strong><?php echo $hours['saturday']; ?></strong>
                        </li>
                        <li class="d-flex justify-content-between py-2">
                            <span><?php echo $isUrdu ? 'اتوار' : 'Sunday'; ?></span>
                            <strong style="color: #e53e3e;"><?php echo $isUrdu ? 'بند' : $hours['sunday']; ?></strong>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/views/frontend/footer.php'; ?>
