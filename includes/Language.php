<?php
/**
 * Language Manager
 * Handles multilingual support (English/Urdu)
 */
class Language {
    
    private static $translations = [
        // Navigation
        'home' => ['en' => 'Home', 'ur' => 'صفحہ اول'],
        'services' => ['en' => 'Services', 'ur' => 'خدمات'],
        'about' => ['en' => 'About Us', 'ur' => 'ہمارے بارے میں'],
        'contact' => ['en' => 'Contact', 'ur' => 'رابطہ'],
        'book_appointment' => ['en' => 'Book Appointment', 'ur' => 'ملاقات بک کریں'],
        'login' => ['en' => 'Login', 'ur' => 'لاگ ان'],
        'logout' => ['en' => 'Logout', 'ur' => 'لاگ آؤٹ'],
        'register' => ['en' => 'Register', 'ur' => 'رجسٹر'],
        'dashboard' => ['en' => 'Dashboard', 'ur' => 'ڈیش بورڈ'],
        'admin_panel' => ['en' => 'Admin Panel', 'ur' => 'ایڈمن پینل'],
        
        // Hero Section
        'hero_title' => ['en' => 'Expert Legal Solutions', 'ur' => 'ماہر قانونی حل'],
        'hero_subtitle' => ['en' => 'Pakistan\'s Premier Law Firm', 'ur' => 'پاکستان کا اعلیٰ ترین لاء فرم'],
        'hero_description' => ['en' => 'Providing exceptional legal services across Pakistan with integrity, expertise, and dedication.', 'ur' => 'پاکستان بھر میں ایمانداری، مہارت اور لگن کے ساتھ غیر معمولی قانونی خدمات فراہم کرنا۔'],
        'consult_now' => ['en' => 'Free Consultation', 'ur' => 'مفت مشاورت'],
        'our_services' => ['en' => 'Our Services', 'ur' => 'ہماری خدمات'],
        
        // Services
        'practice_areas' => ['en' => 'Practice Areas', 'ur' => 'قانونی شعبے'],
        'practice_areas_desc' => ['en' => 'We specialize in over 30 areas of law to serve your legal needs.', 'ur' => 'ہم آپ کی قانونی ضروریات کو پورا کرنے کے لیے 30 سے زیادہ شعبہ ہائے قانون میں مہارت رکھتے ہیں۔'],
        'view_details' => ['en' => 'View Details', 'ur' => 'تفصیلات دیکھیں'],
        'all_services' => ['en' => 'All Services', 'ur' => 'تمام خدمات'],
        'related_faqs' => ['en' => 'Frequently Asked Questions', 'ur' => 'اکثر پوچھے جانے والے سوالات'],
        'book_lawyer' => ['en' => 'Book a Lawyer', 'ur' => 'وکیل بک کریں'],
        
        // Case Categories
        'tax_law' => ['en' => 'Tax Law', 'ur' => 'ٹیکس قانون'],
        'civil_law' => ['en' => 'Civil Law', 'ur' => 'دیوانی قانون'],
        'criminal_law' => ['en' => 'Criminal Law', 'ur' => 'فوجداری قانون'],
        'family_law' => ['en' => 'Family Law', 'ur' => 'خاندانی قانون'],
        'property_law' => ['en' => 'Property Law', 'ur' => 'جائیداد کا قانون'],
        'corporate_law' => ['en' => 'Corporate Law', 'ur' => 'کارپوریٹ قانون'],
        'cyber_crime' => ['en' => 'Cyber Crime', 'ur' => 'سائبر کرائم'],
        'immigration_law' => ['en' => 'Immigration Law', 'ur' => 'امیگریشن قانون'],
        'banking_law' => ['en' => 'Banking Law', 'ur' => 'بینکنگ قانون'],
        'intellectual_property' => ['en' => 'Intellectual Property', 'ur' => 'فکری املاک'],
        'labor_law' => ['en' => 'Labor Law', 'ur' => 'مزدور قانون'],
        'constitutional_law' => ['en' => 'Constitutional Law', 'ur' => 'آئینی قانون'],
        'anti_corruption' => ['en' => 'Anti-Corruption', 'ur' => 'اینٹی کرپشن'],
        'contract_law' => ['en' => 'Contract Law', 'ur' => 'معاہدے کا قانون'],
        'environmental_law' => ['en' => 'Environmental Law', 'ur' => 'ماحولیاتی قانون'],
        'insurance_law' => ['en' => 'Insurance Law', 'ur' => 'انشورنس قانون'],
        'medical_law' => ['en' => 'Medical Law', 'ur' => 'طبی قانون'],
        'media_law' => ['en' => 'Media Law', 'ur' => 'میڈیا قانون'],
        'tax_description' => ['en' => 'Expert handling of income tax, sales tax, and FBR matters.', 'ur' => 'انکم ٹیکس، سیلز ٹیکس، اور ایف بی آر کے معاملات کا ماہرانہ نظم و نسق۔'],
        'civil_description' => ['en' => 'Resolving disputes related to contracts, property, and civil rights.', 'ur' => 'معاہدوں، جائیداد، اور شہری حقوق سے متعلق تنازعات کا حل۔'],
        'criminal_description' => ['en' => 'Defense and prosecution in criminal cases with full legal support.', 'ur' => 'مکمل قانونی معاونت کے ساتھ فوجداری مقدمات میں دفاع اور پراسیکیوشن۔'],
        'family_description' => ['en' => 'Handling divorce, custody, inheritance, and family disputes.', 'ur' => 'طلاق، تحویل، وراثت، اور خاندانی تنازعات کا نمٹارہ۔'],
        'property_description' => ['en' => 'Property disputes, transfers, title verification, and documentation.', 'ur' => 'جائیداد کے تنازعات، منتقلی، ٹائٹل کی تصدیق، اور دستاویزات۔'],
        'corporate_description' => ['en' => 'Company registration, compliance, mergers, and acquisitions.', 'ur' => 'کمپنی کی رجسٹریشن، تعمیل، مرجرز، اور ایکوزیشنز۔'],
        
        // Appointment
        'book_appointment_title' => ['en' => 'Book an Appointment', 'ur' => 'ملاقات بک کریں'],
        'your_name' => ['en' => 'Your Name', 'ur' => 'آپ کا نام'],
        'your_phone' => ['en' => 'Phone Number', 'ur' => 'فون نمبر'],
        'your_email' => ['en' => 'Email Address', 'ur' => 'ای میل ایڈریس'],
        'select_case_type' => ['en' => 'Select Case Type', 'ur' => 'کیس کی قسم منتخب کریں'],
        'preferred_date' => ['en' => 'Preferred Date', 'ur' => 'ترجیحی تاریخ'],
        'preferred_time' => ['en' => 'Preferred Time', 'ur' => 'ترجیحی وقت'],
        'case_details' => ['en' => 'Case Details / Notes', 'ur' => 'کیس کی تفصیلات / نوٹس'],
        'submit_booking' => ['en' => 'Submit Booking', 'ur' => 'بکنگ جمع کرائیں'],
        'booking_success' => ['en' => 'Appointment booked successfully! We will contact you soon.', 'ur' => 'ملاقات کامیابی سے بک ہو گئی! ہم جلد ہی آپ سے رابطہ کریں گے۔'],
        'select_date' => ['en' => 'Select Date', 'ur' => 'تاریخ منتخب کریں'],
        'select_time' => ['en' => 'Select Time', 'ur' => 'وقت منتخب کریں'],
        
        // Contact
        'contact_us' => ['en' => 'Contact Us', 'ur' => 'ہم سے رابطہ کریں'],
        'address' => ['en' => 'Address', 'ur' => 'پتہ'],
        'phone' => ['en' => 'Phone', 'ur' => 'فون'],
        'email' => ['en' => 'Email', 'ur' => 'ای میل'],
        'send_message' => ['en' => 'Send Message', 'ur' => 'پیغام بھیجیں'],
        'your_message' => ['en' => 'Your Message', 'ur' => 'آپ کا پیغام'],
        'message_sent' => ['en' => 'Message sent successfully!', 'ur' => 'پیغام کامیابی سے بھیج دیا گیا!'],
        'office_address' => ['en' => 'Suite 404, 4th Floor, Al-Hafeez Heights, Gulberg III, Lahore, Pakistan', 'ur' => 'سویٹ 404، فورٹھ فلور، الحفیظ ہائٹس، گلبرگ III، لاہور، پاکستان'],
        
        // Why Choose Us
        'why_choose_us' => ['en' => 'Why Choose Us', 'ur' => 'ہمیں کیوں چنیں'],
        'years_experience' => ['en' => '25+ Years Experience', 'ur' => '25+ سال کا تجربہ'],
        'expert_lawyers' => ['en' => 'Expert Lawyers', 'ur' => 'ماہر وکلاء'],
        'cases_won' => ['en' => '5000+ Cases Won', 'ur' => '5000+ کیسز جیتے'],
        'client_satisfaction' => ['en' => '98% Client Satisfaction', 'ur' => '98% کلائنٹ satisfaction'],
        
        // Footer
        'quick_links' => ['en' => 'Quick Links', 'ur' => 'فوری لنکس'],
        'our_office' => ['en' => 'Our Office', 'ur' => 'ہمارا دفتر'],
        'follow_us' => ['en' => 'Follow Us', 'ur' => 'ہمیں فالو کریں'],
        'all_rights_reserved' => ['en' => 'All Rights Reserved', 'ur' => 'جملہ حقوق محفوظ ہیں'],
        'privacy_policy' => ['en' => 'Privacy Policy', 'ur' => 'پرائیویسی پالیسی'],
        'terms_of_service' => ['en' => 'Terms of Service', 'ur' => 'سروس کی شرائط'],
        
        // Admin
        'total_appointments' => ['en' => 'Total Appointments', 'ur' => 'کل ملاقاتیں'],
        'total_clients' => ['en' => 'Total Clients', 'ur' => 'کل کلائنٹس'],
        'total_cases' => ['en' => 'Total Cases', 'ur' => 'کل کیسز'],
        'pending_appointments' => ['en' => 'Pending Appointments', 'ur' => 'زیر التواء ملاقاتیں'],
        'recent_appointments' => ['en' => 'Recent Appointments', 'ur' => 'حالیہ ملاقاتیں'],
        'manage_categories' => ['en' => 'Manage Categories', 'ur' => 'کیٹیگریز کا انتظام'],
        'manage_appointments' => ['en' => 'Manage Appointments', 'ur' => 'ملاقاتیں کا انتظام'],
        'manage_clients' => ['en' => 'Manage Clients', 'ur' => 'کلائنٹس کا انتظام'],
        'site_settings' => ['en' => 'Site Settings', 'ur' => 'سائٹ کی ترتیبات'],
        'save_changes' => ['en' => 'Save Changes', 'ur' => 'تبدیلیاں محفوظ کریں'],
        'cancel' => ['en' => 'Cancel', 'ur' => 'منسوخ کریں'],
        'delete' => ['en' => 'Delete', 'ur' => 'حذف کریں'],
        'edit' => ['en' => 'Edit', 'ur' => 'ترمیم کریں'],
        'add_new' => ['en' => 'Add New', 'ur' => 'نیا شامل کریں'],
        'status' => ['en' => 'Status', 'ur' => 'حالت'],
        'pending' => ['en' => 'Pending', 'ur' => 'زیر التواء'],
        'approved' => ['en' => 'Approved', 'ur' => 'منظور شدہ'],
        'completed' => ['en' => 'Completed', 'ur' => 'مکمل'],
        'cancelled' => ['en' => 'Cancelled', 'ur' => 'منسوخ'],
        'actions' => ['en' => 'Actions', 'ur' => 'عمل'],
        'search' => ['en' => 'Search', 'ur' => 'تلاش'],
        'whatsapp_us' => ['en' => 'WhatsApp Us', 'ur' => 'واٹس ایپ کریں'],
    ];
    
    /**
     * Get translation
     */
    public static function get($key, $lang = null) {
        if ($lang === null) {
            $lang = Session::getLanguage();
        }
        return self::$translations[$key][$lang] ?? self::$translations[$key]['en'] ?? $key;
    }
    
    /**
     * Get current language
     */
    public static function current() {
        return Session::getLanguage();
    }
    
    /**
     * Get language direction
     */
    public static function direction() {
        return Session::isUrdu() ? 'rtl' : 'ltr';
    }
    
    /**
     * Get language attribute for HTML tag
     */
    public static function htmlLang() {
        return Session::isUrdu() ? 'ur' : 'en';
    }
}
?>
