<?php
/**
 * Settings Model
 * Manages website settings and configuration
 */
class Settings {
    private $db;
    private $table = 'settings';
    private $cache = [];
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        $this->loadAll();
    }
    
    /**
     * Load all settings into cache
     */
    private function loadAll() {
        try {
            $stmt = $this->db->query("SELECT * FROM {$this->table}");
            $settings = $stmt->fetchAll();
            foreach ($settings as $setting) {
                $this->cache[$setting['setting_key']] = $setting['setting_value'];
            }
        } catch (Exception $e) {
            // Table may not exist yet - use defaults
            $this->cache = [];
        }
    }
    
    /**
     * Get setting value
     */
    public function get($key, $default = null) {
        return $this->cache[$key] ?? $default;
    }
    
    /**
     * Set setting value
     */
    public function set($key, $value) {
        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (setting_key, setting_value, updated_at) 
            VALUES (:key, :value, NOW()) 
            ON DUPLICATE KEY UPDATE setting_value = :value, updated_at = NOW()
        ");
        $result = $stmt->execute([':key' => $key, ':value' => $value]);
        
        if ($result) {
            $this->cache[$key] = $value;
        }
        
        return $result;
    }
    
    /**
     * Set multiple settings
     */
    public function setMultiple($settings) {
        $this->db->beginTransaction();
        try {
            foreach ($settings as $key => $value) {
                $this->set($key, $value);
            }
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }
    
    /**
     * Get all settings
     */
    public function getAll() {
        return $this->cache;
    }
    
    /**
     * Get site name
     */
    public function getSiteName() {
        return $this->get('site_name', 'Pakistan Law Associates');
    }
    
    /**
     * Get site name in Urdu
     */
    public function getSiteNameUrdu() {
        return $this->get('site_name_urdu', 'پاکستان لا ایسوسی ایٹس');
    }
    
    /**
     * Get site tagline
     */
    public function getTagline() {
        return $this->get('site_tagline', 'Justice Delivered with Excellence');
    }
    
    /**
     * Get contact info
     */
    public function getContactInfo() {
        return [
            'address' => $this->get('contact_address', 'Suite 404, Al-Hafeez Heights, Gulberg III, Lahore'),
            'phone' => $this->get('contact_phone', '+92-300-1234567'),
            'phone2' => $this->get('contact_phone2', '+92-42-35781234'),
            'email' => $this->get('contact_email', 'info@pakistanlaw.com'),
            'whatsapp' => $this->get('whatsapp_number', '+923001234567'),
        ];
    }
    
    /**
     * Get social links
     */
    public function getSocialLinks() {
        return [
            'facebook' => $this->get('social_facebook', '#'),
            'twitter' => $this->get('social_twitter', '#'),
            'instagram' => $this->get('social_instagram', '#'),
            'linkedin' => $this->get('social_linkedin', '#'),
            'youtube' => $this->get('social_youtube', '#'),
        ];
    }
    
    /**
     * Get SEO settings
     */
    public function getSEO() {
        return [
            'meta_title' => $this->get('seo_title', 'Pakistan Law Associates - Expert Legal Services'),
            'meta_description' => $this->get('seo_description', 'Leading law firm in Pakistan offering expert legal services in Tax, Civil, Criminal, Family, Corporate Law and 25+ practice areas.'),
            'meta_keywords' => $this->get('seo_keywords', 'law firm pakistan, lawyer lahore, tax law, civil law, criminal law, family law'),
        ];
    }
    
    /**
     * Get business hours
     */
    public function getBusinessHours() {
        return [
            'monday_friday' => $this->get('hours_weekdays', '9:00 AM - 6:00 PM'),
            'saturday' => $this->get('hours_saturday', '10:00 AM - 2:00 PM'),
            'sunday' => $this->get('hours_sunday', 'Closed'),
        ];
    }
    
    /**
     * Seed default settings
     */
    public function seedDefaults() {
        $defaults = [
            'site_name' => 'Pakistan Law Associates',
            'site_name_urdu' => 'پاکستان لا ایسوسی ایٹس',
            'site_tagline' => 'Justice Delivered with Excellence',
            'site_tagline_urdu' => 'انصاف عمدگی کے ساتھ',
            'contact_address' => 'Suite 404, 4th Floor, Al-Hafeez Heights, Gulberg III, Lahore, Pakistan',
            'contact_phone' => '+92-300-1234567',
            'contact_phone2' => '+92-42-35781234',
            'contact_email' => 'info@pakistanlaw.com',
            'whatsapp_number' => '+923001234567',
            'social_facebook' => 'https://facebook.com/pakistanlaw',
            'social_twitter' => 'https://twitter.com/pakistanlaw',
            'social_instagram' => 'https://instagram.com/pakistanlaw',
            'social_linkedin' => 'https://linkedin.com/company/pakistanlaw',
            'social_youtube' => 'https://youtube.com/pakistanlaw',
            'seo_title' => 'Pakistan Law Associates - Expert Legal Services in Pakistan',
            'seo_description' => 'Leading law firm in Pakistan specializing in Tax, Civil, Criminal, Family, Corporate Law and 30+ practice areas. Free consultation available.',
            'seo_keywords' => 'law firm pakistan, lawyer lahore, best lawyers, tax law, civil law, criminal law, family lawyer, corporate law',
            'hours_weekdays' => '9:00 AM - 6:00 PM',
            'hours_saturday' => '10:00 AM - 2:00 PM',
            'hours_sunday' => 'Closed',
            'footer_text_en' => 'Pakistan Law Associates is a premier law firm providing comprehensive legal services across Pakistan.',
            'footer_text_ur' => 'پاکستان لا ایسوسی ایٹس ایک اعلیٰ ترین لا فرم ہے جو پاکستان بھر میں جامع قانونی خدمات فراہم کرتی ہے۔',
        ];
        
        foreach ($defaults as $key => $value) {
            if (empty($this->get($key))) {
                $this->set($key, $value);
            }
        }
    }
}
?>
