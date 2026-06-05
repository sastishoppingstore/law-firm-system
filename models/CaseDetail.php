<?php
/**
 * Case Detail Model
 * Stores detailed Urdu/English content for each case type
 */
class CaseDetail extends BaseModel {
    protected $table = 'case_details';
    protected $fillable = [
        'category_id', 'title_en', 'title_ur', 'content_en', 'content_ur',
        'process_steps_en', 'process_steps_ur', 'required_documents_en', 'required_documents_ur',
        'faq_en', 'faq_ur', 'meta_tags', 'views_count', 'status'
    ];
    
    /**
     * Get detail by category
     */
    public function getByCategory($categoryId) {
        return $this->findOneBy('category_id', $categoryId);
    }
    
    /**
     * Get full case detail with category info
     */
    public function getFullDetail($categoryId) {
        $stmt = $this->db->prepare("
            SELECT cd.*, cc.name_en, cc.name_ur, cc.icon, cc.color, cc.slug,
                   cc.description_en as cat_desc_en, cc.description_ur as cat_desc_ur
            FROM {$this->table} cd
            JOIN case_categories cc ON cd.category_id = cc.id
            WHERE cd.category_id = :cat_id AND cd.status = 'active'
            LIMIT 1
        ");
        $stmt->execute([':cat_id' => $categoryId]);
        return $stmt->fetch();
    }
    
    /**
     * Get detail by category slug
     */
    public function getBySlug($slug) {
        $stmt = $this->db->prepare("
            SELECT cd.*, cc.name_en, cc.name_ur, cc.icon, cc.color, cc.slug,
                   cc.description_en as cat_desc_en, cc.description_ur as cat_desc_ur
            FROM {$this->table} cd
            JOIN case_categories cc ON cd.category_id = cc.id
            WHERE cc.slug = :slug AND cd.status = 'active'
            LIMIT 1
        ");
        $stmt->execute([':slug' => $slug]);
        return $stmt->fetch();
    }
    
    /**
     * Increment views
     */
    public function incrementViews($id) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET views_count = views_count + 1 WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
    
    /**
     * Get popular cases
     */
    public function getPopular($limit = 6) {
        $stmt = $this->db->prepare("
            SELECT cd.*, cc.name_en, cc.name_ur, cc.icon, cc.color, cc.slug
            FROM {$this->table} cd
            JOIN case_categories cc ON cd.category_id = cc.id
            WHERE cd.status = 'active'
            ORDER BY cd.views_count DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Get content in current language
     */
    public function getLocalizedContent($detail, $field, $lang = null) {
        if ($lang === null) $lang = Session::getLanguage();
        $fieldName = $field . '_' . $lang;
        $fallback = $field . '_en';
        return !empty($detail[$fieldName]) ? $detail[$fieldName] : ($detail[$fallback] ?? '');
    }
    
    /**
     * Parse FAQ from JSON
     */
    public function parseFAQ($faqJson) {
        if (empty($faqJson)) return [];
        $decoded = json_decode($faqJson, true);
        return is_array($decoded) ? $decoded : [];
    }
    
    /**
     * Parse process steps from JSON
     */
    public function parseSteps($stepsJson) {
        if (empty($stepsJson)) return [];
        $decoded = json_decode($stepsJson, true);
        return is_array($decoded) ? $decoded : [];
    }
    
    /**
     * Seed default content for a category
     */
    public function seedForCategory($categoryId, $categoryName) {
        $existing = $this->getByCategory($categoryId);
        if ($existing) return;
        
        $faq = [
            ['q' => 'What is the process for ' . $categoryName . ' cases?', 'a' => 'The process involves initial consultation, document preparation, filing, and court proceedings.'],
            ['q' => 'How long does a typical case take?', 'a' => 'Case duration varies depending on complexity, typically ranging from 3 months to 2 years.'],
            ['q' => 'What documents are required?', 'a' => 'Required documents include identity proof, relevant contracts or agreements, and supporting evidence.'],
            ['q' => 'What are the estimated fees?', 'a' => 'Fees depend on case complexity. We offer free initial consultation to discuss your case.']
        ];
        
        $faqUrdu = [
            ['q' => $categoryName . ' کے کیسز کا عمل کیا ہے؟', 'a' => 'اس عمل میں ابتدائی مشاورت، دستاویزات کی تیاری، دائر کرنا، اور عدالتی کارروائیاں شامل ہیں۔'],
            ['q' => 'ایک عام کیس کتنا وقت لیتا ہے؟', 'a' => 'کیس کی مدت پیچیدگی پر منحصر ہے، عام طور پر 3 ماہ سے 2 سال تک۔'],
            ['q' => 'کن دستاویزات کی ضرورت ہے؟', 'a' => 'ضروری دستاویزات میں شناختی ثبوت، متعلقہ معاہدے، اور معاون ثبوت شامل ہیں۔'],
            ['q' => 'تخمیناً فیس کتنی ہوگی؟', 'a' => 'فیس کیس کی پیچیدگی پر منحصر ہے۔ ہم آپ کے کیس پر بات کرنے کے لیے مفت ابتدائی مشاورت پیش کرتے ہیں۔']
        ];
        
        $steps = [
            'Initial Consultation and Case Assessment',
            'Document Collection and Review',
            'Legal Strategy Development',
            'Filing and Court Proceedings',
            'Resolution and Follow-up'
        ];
        
        $stepsUrdu = [
            'ابتدائی مشاورت اور کیس کا جائزہ',
            'دستاویزات کی جمع آوری اور جائزہ',
            'قانونی حکمت عملی کی تیاری',
            'دائر کرنا اور عدالتی کارروائیاں',
            'حل اور فالو اپ'
        ];
        
        $docs = [
            'CNIC / Passport Copy',
            'Relevant Contracts or Agreements',
            'Supporting Evidence Documents',
            'Power of Attorney (if applicable)',
            'Any Previous Court Orders'
        ];
        
        $docsUrdu = [
            'شناختی کارڈ / پاسپورٹ کی کاپی',
            'متعلقہ معاہدے',
            'معاون ثبوت کی دستاویزات',
            'وکالت نامہ (اگر قابل اطلاق ہو)',
            'کسی بھی سابقہ عدالتی احکامات'
        ];
        
        $data = [
            'category_id' => $categoryId,
            'title_en' => $categoryName . ' - Comprehensive Legal Services',
            'title_ur' => $categoryName . '- جامع قانونی خدمات',
            'content_en' => 'Our expert legal team provides comprehensive services for ' . $categoryName . ' matters in Pakistan. We handle cases with professionalism and dedication to achieve the best possible outcomes for our clients.',
            'content_ur' => 'ہماری ماہر قانونی ٹیم پاکستان میں ' . $categoryName . ' کے معاملات کے لیے جامع خدمات فراہم کرتی ہے۔ ہم اپنے کلائنٹس کے لیے بہترین ممکنہ نتائج حاصل کرنے کے لیے پیشہ ورانہ انداز اور لگن کے ساتھ کیسز کا نظم و نسق کرتے ہیں۔',
            'process_steps_en' => json_encode($steps),
            'process_steps_ur' => json_encode($stepsUrdu),
            'required_documents_en' => json_encode($docs),
            'required_documents_ur' => json_encode($docsUrdu),
            'faq_en' => json_encode($faq),
            'faq_ur' => json_encode($faqUrdu),
            'status' => 'active'
        ];
        
        $this->create($data);
    }
}
?>
