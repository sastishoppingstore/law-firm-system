<?php
/**
 * Admin - Site Settings
 */
$pageTitle = 'Site Settings';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/BaseModel.php';
require_once __DIR__ . '/../includes/Security.php';
require_once __DIR__ . '/../includes/Session.php';
require_once __DIR__ . '/../models/Settings.php';

Session::init();
require __DIR__ . '/includes/layout.php';

$settings = new Settings();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfToken = $_POST['csrf_token'] ?? '';
    
    if (!Security::validateToken($csrfToken)) {
        Session::setFlash('danger', 'Invalid security token.');
    } else {
        $newSettings = [
            // Site Info
            'site_name' => Security::sanitize($_POST['site_name'] ?? '', 'string'),
            'site_name_urdu' => $_POST['site_name_urdu'] ?? '',
            'site_tagline' => Security::sanitize($_POST['site_tagline'] ?? '', 'string'),
            'site_tagline_urdu' => $_POST['site_tagline_urdu'] ?? '',
            
            // Contact
            'contact_address' => Security::sanitize($_POST['contact_address'] ?? '', 'string'),
            'contact_phone' => Security::sanitize($_POST['contact_phone'] ?? '', 'string'),
            'contact_phone2' => Security::sanitize($_POST['contact_phone2'] ?? '', 'string'),
            'contact_email' => Security::sanitize($_POST['contact_email'] ?? '', 'email'),
            'whatsapp_number' => Security::sanitize($_POST['whatsapp_number'] ?? '', 'string'),
            
            // Social
            'social_facebook' => Security::sanitize($_POST['social_facebook'] ?? '', 'url'),
            'social_twitter' => Security::sanitize($_POST['social_twitter'] ?? '', 'url'),
            'social_instagram' => Security::sanitize($_POST['social_instagram'] ?? '', 'url'),
            'social_linkedin' => Security::sanitize($_POST['social_linkedin'] ?? '', 'url'),
            'social_youtube' => Security::sanitize($_POST['social_youtube'] ?? '', 'url'),
            
            // SEO
            'seo_title' => Security::sanitize($_POST['seo_title'] ?? '', 'string'),
            'seo_description' => Security::sanitize($_POST['seo_description'] ?? '', 'string'),
            'seo_keywords' => Security::sanitize($_POST['seo_keywords'] ?? '', 'string'),
            
            // Business Hours
            'hours_weekdays' => Security::sanitize($_POST['hours_weekdays'] ?? '', 'string'),
            'hours_saturday' => Security::sanitize($_POST['hours_saturday'] ?? '', 'string'),
            'hours_sunday' => Security::sanitize($_POST['hours_sunday'] ?? '', 'string'),
            
            // Footer
            'footer_text_en' => Security::sanitize($_POST['footer_text_en'] ?? '', 'string'),
            'footer_text_ur' => $_POST['footer_text_ur'] ?? '',
        ];
        
        if ($settings->setMultiple($newSettings)) {
            Session::setFlash('success', 'Settings saved successfully.');
        } else {
            Session::setFlash('danger', 'Failed to save settings.');
        }
    }
    
    header('Location: /admin/settings.php');
    exit;
}

// Get current settings
$allSettings = $settings->getAll();
?>

<form method="POST">
    <?php echo Security::csrfField(); ?>
    
    <!-- Site Information -->
    <div class="content-card mb-4">
        <div class="card-header-custom">
            <h5><i class="fas fa-info-circle me-2" style="color: var(--secondary-color);"></i>Site Information</h5>
        </div>
        <div class="card-body-custom">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Site Name (English) *</label>
                    <input type="text" name="site_name" class="form-control form-control-admin" required
                           value="<?php echo Security::xssClean($allSettings['site_name'] ?? 'Pakistan Law Associates'); ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Site Name (Urdu)</label>
                    <input type="text" name="site_name_urdu" class="form-control form-control-admin" dir="rtl"
                           value="<?php echo $allSettings['site_name_urdu'] ?? ''; ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Tagline (English)</label>
                    <input type="text" name="site_tagline" class="form-control form-control-admin"
                           value="<?php echo Security::xssClean($allSettings['site_tagline'] ?? ''); ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Tagline (Urdu)</label>
                    <input type="text" name="site_tagline_urdu" class="form-control form-control-admin" dir="rtl"
                           value="<?php echo $allSettings['site_tagline_urdu'] ?? ''; ?>">
                </div>
            </div>
        </div>
    </div>
    
    <!-- Contact Information -->
    <div class="content-card mb-4">
        <div class="card-header-custom">
            <h5><i class="fas fa-address-card me-2" style="color: var(--secondary-color);"></i>Contact Information</h5>
        </div>
        <div class="card-body-custom">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Address</label>
                    <textarea name="contact_address" class="form-control form-control-admin" rows="2"><?php echo Security::xssClean($allSettings['contact_address'] ?? ''); ?></textarea>
                </div>
                <div class="col-md-3">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Phone</label>
                    <input type="text" name="contact_phone" class="form-control form-control-admin"
                           value="<?php echo Security::xssClean($allSettings['contact_phone'] ?? ''); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Phone 2</label>
                    <input type="text" name="contact_phone2" class="form-control form-control-admin"
                           value="<?php echo Security::xssClean($allSettings['contact_phone2'] ?? ''); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Email</label>
                    <input type="email" name="contact_email" class="form-control form-control-admin"
                           value="<?php echo Security::xssClean($allSettings['contact_email'] ?? ''); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">WhatsApp Number</label>
                    <input type="text" name="whatsapp_number" class="form-control form-control-admin"
                           value="<?php echo Security::xssClean($allSettings['whatsapp_number'] ?? ''); ?>">
                </div>
            </div>
        </div>
    </div>
    
    <!-- Social Links -->
    <div class="content-card mb-4">
        <div class="card-header-custom">
            <h5><i class="fas fa-share-alt me-2" style="color: var(--secondary-color);"></i>Social Media Links</h5>
        </div>
        <div class="card-body-custom">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;"><i class="fab fa-facebook me-1"></i>Facebook</label>
                    <input type="url" name="social_facebook" class="form-control form-control-admin"
                           value="<?php echo Security::xssClean($allSettings['social_facebook'] ?? ''); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;"><i class="fab fa-twitter me-1"></i>Twitter</label>
                    <input type="url" name="social_twitter" class="form-control form-control-admin"
                           value="<?php echo Security::xssClean($allSettings['social_twitter'] ?? ''); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;"><i class="fab fa-instagram me-1"></i>Instagram</label>
                    <input type="url" name="social_instagram" class="form-control form-control-admin"
                           value="<?php echo Security::xssClean($allSettings['social_instagram'] ?? ''); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;"><i class="fab fa-linkedin me-1"></i>LinkedIn</label>
                    <input type="url" name="social_linkedin" class="form-control form-control-admin"
                           value="<?php echo Security::xssClean($allSettings['social_linkedin'] ?? ''); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;"><i class="fab fa-youtube me-1"></i>YouTube</label>
                    <input type="url" name="social_youtube" class="form-control form-control-admin"
                           value="<?php echo Security::xssClean($allSettings['social_youtube'] ?? ''); ?>">
                </div>
            </div>
        </div>
    </div>
    
    <!-- SEO Settings -->
    <div class="content-card mb-4">
        <div class="card-header-custom">
            <h5><i class="fas fa-search me-2" style="color: var(--secondary-color);"></i>SEO Settings</h5>
        </div>
        <div class="card-body-custom">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Meta Title</label>
                    <input type="text" name="seo_title" class="form-control form-control-admin"
                           value="<?php echo Security::xssClean($allSettings['seo_title'] ?? ''); ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Meta Keywords</label>
                    <input type="text" name="seo_keywords" class="form-control form-control-admin"
                           value="<?php echo Security::xssClean($allSettings['seo_keywords'] ?? ''); ?>"
                           placeholder="law, lawyer, pakistan, tax, civil, criminal">
                </div>
                <div class="col-12">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Meta Description</label>
                    <textarea name="seo_description" class="form-control form-control-admin" rows="2"><?php echo Security::xssClean($allSettings['seo_description'] ?? ''); ?></textarea>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Business Hours -->
    <div class="content-card mb-4">
        <div class="card-header-custom">
            <h5><i class="far fa-clock me-2" style="color: var(--secondary-color);"></i>Business Hours</h5>
        </div>
        <div class="card-body-custom">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Monday - Friday</label>
                    <input type="text" name="hours_weekdays" class="form-control form-control-admin"
                           value="<?php echo Security::xssClean($allSettings['hours_weekdays'] ?? '9:00 AM - 6:00 PM'); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Saturday</label>
                    <input type="text" name="hours_saturday" class="form-control form-control-admin"
                           value="<?php echo Security::xssClean($allSettings['hours_saturday'] ?? '10:00 AM - 2:00 PM'); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Sunday</label>
                    <input type="text" name="hours_sunday" class="form-control form-control-admin"
                           value="<?php echo Security::xssClean($allSettings['hours_sunday'] ?? 'Closed'); ?>">
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer Text -->
    <div class="content-card mb-4">
        <div class="card-header-custom">
            <h5><i class="fas fa-paragraph me-2" style="color: var(--secondary-color);"></i>Footer Text</h5>
        </div>
        <div class="card-body-custom">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Footer Text (English)</label>
                    <textarea name="footer_text_en" class="form-control form-control-admin" rows="2"><?php echo Security::xssClean($allSettings['footer_text_en'] ?? ''); ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Footer Text (Urdu)</label>
                    <textarea name="footer_text_ur" class="form-control form-control-admin" rows="2" dir="rtl"><?php echo $allSettings['footer_text_ur'] ?? ''; ?></textarea>
                </div>
            </div>
        </div>
    </div>
    
    <div class="d-flex gap-3 mb-4">
        <button type="submit" class="btn btn-gold btn-lg">
            <i class="fas fa-save me-2"></i>Save All Settings
        </button>
        <a href="/" target="_blank" class="btn btn-outline-primary btn-lg">
            <i class="fas fa-eye me-2"></i>Preview Website
        </a>
    </div>
</form>

<?php require __DIR__ . '/includes/layout_footer.php'; ?>
