<?php
/**
 * Case Category Model
 * Handles case types and categories (30+ types)
 */
class Category extends BaseModel {
    protected $table = 'case_categories';
    protected $fillable = [
        'name_en', 'name_ur', 'slug', 'description_en', 'description_ur', 
        'icon', 'color', 'sort_order', 'status', 'meta_title', 'meta_description'
    ];
    
    /**
     * Get active categories
     */
    public function getActive() {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE status = 'active' ORDER BY sort_order ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Get category by slug
     */
    public function getBySlug($slug) {
        return $this->findOneBy('slug', $slug);
    }
    
    /**
     * Get category name in current language
     */
    public function getName($category, $lang = null) {
        if ($lang === null) $lang = Session::getLanguage();
        return $lang === 'ur' && !empty($category['name_ur']) ? $category['name_ur'] : $category['name_en'];
    }
    
    /**
     * Get category description in current language
     */
    public function getDescription($category, $lang = null) {
        if ($lang === null) $lang = Session::getLanguage();
        return $lang === 'ur' && !empty($category['description_ur']) ? $category['description_ur'] : $category['description_en'];
    }
    
    /**
     * Seed default categories
     */
    public function seedDefaults() {
        $categories = [
            ['name_en' => 'Tax Law', 'name_ur' => 'ٹیکس قانون', 'slug' => 'tax-law', 'icon' => 'fa-file-invoice-dollar', 'color' => '#1a365d'],
            ['name_en' => 'Civil Law', 'name_ur' => 'دیوانی قانون', 'slug' => 'civil-law', 'icon' => 'fa-balance-scale', 'color' => '#2c5282'],
            ['name_en' => 'Criminal Law', 'name_ur' => 'فوجداری قانون', 'slug' => 'criminal-law', 'icon' => 'fa-gavel', 'color' => '#744210'],
            ['name_en' => 'Family Law', 'name_ur' => 'خاندانی قانون', 'slug' => 'family-law', 'icon' => 'fa-users', 'color' => '#702459'],
            ['name_en' => 'Property Law', 'name_ur' => 'جائیداد کا قانون', 'slug' => 'property-law', 'icon' => 'fa-building', 'color' => '#234e52'],
            ['name_en' => 'Corporate Law', 'name_ur' => 'کارپوریٹ قانون', 'slug' => 'corporate-law', 'icon' => 'fa-briefcase', 'color' => '#2d3748'],
            ['name_en' => 'Cyber Crime', 'name_ur' => 'سائبر کرائم', 'slug' => 'cyber-crime', 'icon' => 'fa-laptop-code', 'color' => '#44337a'],
            ['name_en' => 'Immigration Law', 'name_ur' => 'امیگریشن قانون', 'slug' => 'immigration-law', 'icon' => 'fa-passport', 'color' => '#1a365d'],
            ['name_en' => 'Banking Law', 'name_ur' => 'بینکنگ قانون', 'slug' => 'banking-law', 'icon' => 'fa-university', 'color' => '#702459'],
            ['name_en' => 'Intellectual Property', 'name_ur' => 'فکری املاک', 'slug' => 'intellectual-property', 'icon' => 'fa-lightbulb', 'color' => '#744210'],
            ['name_en' => 'Labor Law', 'name_ur' => 'مزدور قانون', 'slug' => 'labor-law', 'icon' => 'fa-hard-hat', 'color' => '#234e52'],
            ['name_en' => 'Constitutional Law', 'name_ur' => 'آئینی قانون', 'slug' => 'constitutional-law', 'icon' => 'fa-landmark', 'color' => '#2d3748'],
            ['name_en' => 'Anti-Corruption', 'name_ur' => 'اینٹی کرپشن', 'slug' => 'anti-corruption', 'icon' => 'fa-shield-alt', 'color' => '#44337a'],
            ['name_en' => 'Contract Law', 'name_ur' => 'معاہدے کا قانون', 'slug' => 'contract-law', 'icon' => 'fa-file-signature', 'color' => '#1a365d'],
            ['name_en' => 'Environmental Law', 'name_ur' => 'ماحولیاتی قانون', 'slug' => 'environmental-law', 'icon' => 'fa-leaf', 'color' => '#234e52'],
            ['name_en' => 'Insurance Law', 'name_ur' => 'انشورنس قانون', 'slug' => 'insurance-law', 'icon' => 'fa-shield-alt', 'color' => '#2c5282'],
            ['name_en' => 'Medical Law', 'name_ur' => 'طبی قانون', 'slug' => 'medical-law', 'icon' => 'fa-user-md', 'color' => '#702459'],
            ['name_en' => 'Media Law', 'name_ur' => 'میڈیا قانون', 'slug' => 'media-law', 'icon' => 'fa-newspaper', 'color' => '#744210'],
            ['name_en' => 'Consumer Protection', 'name_ur' => 'صارف تحفظ', 'slug' => 'consumer-protection', 'icon' => 'fa-shopping-cart', 'color' => '#44337a'],
            ['name_en' => 'Election Law', 'name_ur' => 'الیکشن قانون', 'slug' => 'election-law', 'icon' => 'fa-vote-yea', 'color' => '#2d3748'],
            ['name_en' => 'Energy Law', 'name_ur' => 'توانائی قانون', 'slug' => 'energy-law', 'icon' => 'fa-bolt', 'color' => '#744210'],
            ['name_en' => 'Aviation Law', 'name_ur' => 'ایوی ایشن قانون', 'slug' => 'aviation-law', 'icon' => 'fa-plane', 'color' => '#1a365d'],
            ['name_en' => 'Maritime Law', 'name_ur' => 'سمندری قانون', 'slug' => 'maritime-law', 'icon' => 'fa-ship', 'color' => '#2c5282'],
            ['name_en' => 'Tax Appeals', 'name_ur' => 'ٹیکس اپیلز', 'slug' => 'tax-appeals', 'icon' => 'fa-file-alt', 'color' => '#234e52'],
            ['name_en' => 'Customs Law', 'name_ur' => 'کسٹم قانون', 'slug' => 'customs-law', 'icon' => 'fa-box', 'color' => '#702459'],
            ['name_en' => 'NGO Law', 'name_ur' => 'این جی او قانون', 'slug' => 'ngo-law', 'icon' => 'fa-hand-holding-heart', 'color' => '#44337a'],
            ['name_en' => 'Education Law', 'name_ur' => 'تعلیمی قانون', 'slug' => 'education-law', 'icon' => 'fa-graduation-cap', 'color' => '#2d3748'],
            ['name_en' => 'Real Estate', 'name_ur' => 'ریئل اسٹیٹ', 'slug' => 'real-estate', 'icon' => 'fa-home', 'color' => '#1a365d'],
            ['name_en' => 'Trust & Estates', 'name_ur' => 'ٹرسٹ و اسٹیٹس', 'slug' => 'trust-estates', 'icon' => 'fa-file-contract', 'color' => '#2c5282'],
            ['name_en' => 'Arbitration', 'name_ur' => 'ثالثی', 'slug' => 'arbitration', 'icon' => 'fa-handshake', 'color' => '#744210'],
            ['name_en' => 'Human Rights', 'name_ur' => 'انسانی حقوق', 'slug' => 'human-rights', 'icon' => 'fa-fist-raised', 'color' => '#44337a'],
            ['name_en' => 'Defamation Law', 'name_ur' => 'توہین قانون', 'slug' => 'defamation-law', 'icon' => 'fa-comment-slash', 'color' => '#702459'],
        ];
        
        $count = 0;
        foreach ($categories as $cat) {
            $existing = $this->getBySlug($cat['slug']);
            if (!$existing) {
                $cat['sort_order'] = ++$count;
                $cat['status'] = 'active';
                $cat['description_en'] = 'Expert legal services for ' . $cat['name_en'] . ' matters in Pakistan.';
                $cat['description_ur'] = 'پاکستان میں ' . $cat['name_ur'] . ' کے معاملات کے لیے ماہرانہ قانونی خدمات۔';
                $this->create($cat);
            }
        }
        return $count;
    }
}
?>
