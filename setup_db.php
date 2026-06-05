<?php
/**
 * InfinityFree Database Setup Script
 * Run once after upload to create tables and seed data
 */
$pdo = new PDO('mysql:host=sdb-j.hosting.stackcp.net;dbname=lawfirm-3139300760;charset=utf8mb4', 'lawfirm-3139300760', 'Wafa@1122', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

$tables = [
"CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `role` enum('admin','staff') DEFAULT 'staff',
  `status` enum('active','inactive') DEFAULT 'active',
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

"CREATE TABLE IF NOT EXISTS `case_categories` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name_en` varchar(100) NOT NULL,
  `name_ur` varchar(100) DEFAULT NULL,
  `slug` varchar(100) NOT NULL,
  `description_en` text,
  `description_ur` text,
  `icon` varchar(50) DEFAULT 'fa-gavel',
  `color` varchar(20) DEFAULT '#1a365d',
  `sort_order` int(11) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'active',
  `meta_title` varchar(200) DEFAULT NULL,
  `meta_description` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

"CREATE TABLE IF NOT EXISTS `case_details` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int(11) unsigned NOT NULL,
  `title_en` varchar(200) NOT NULL,
  `title_ur` varchar(200) DEFAULT NULL,
  `content_en` longtext,
  `content_ur` longtext,
  `process_steps_en` json DEFAULT NULL,
  `process_steps_ur` json DEFAULT NULL,
  `required_documents_en` json DEFAULT NULL,
  `required_documents_ur` json DEFAULT NULL,
  `faq_en` json DEFAULT NULL,
  `faq_ur` json DEFAULT NULL,
  `meta_tags` varchar(255) DEFAULT NULL,
  `views_count` int(11) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `category_id` (`category_id`),
  CONSTRAINT `fk_case_details_category` FOREIGN KEY (`category_id`) REFERENCES `case_categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

"CREATE TABLE IF NOT EXISTS `appointments` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `client_name` varchar(100) NOT NULL,
  `client_phone` varchar(20) NOT NULL,
  `client_email` varchar(100) DEFAULT NULL,
  `case_type` int(11) unsigned DEFAULT NULL,
  `preferred_date` date NOT NULL,
  `preferred_time` varchar(10) NOT NULL,
  `notes` text,
  `status` enum('pending','approved','completed','cancelled') DEFAULT 'pending',
  `admin_notes` text,
  `assigned_to` int(11) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_appointments_category` FOREIGN KEY (`case_type`) REFERENCES `case_categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_appointments_assigned` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

"CREATE TABLE IF NOT EXISTS `clients` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text,
  `city` varchar(50) DEFAULT NULL,
  `cnic` varchar(20) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `notes` text,
  `created_by` int(11) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `phone` (`phone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

"CREATE TABLE IF NOT EXISTS `messages` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `status` enum('unread','read','replied') DEFAULT 'unread',
  `admin_reply` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

"CREATE TABLE IF NOT EXISTS `settings` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` longtext,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
];

$pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
foreach ($tables as $sql) $pdo->exec($sql);
$pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
echo "Tables created!<br>";

// Admin user
$hash = password_hash('admin123', PASSWORD_BCRYPT, ['cost' => 12]);
$stmt = $pdo->prepare("INSERT IGNORE INTO users (name, email, password, role, status) VALUES (?, ?, ?, 'admin', 'active')");
$stmt->execute(['Admin', 'admin@lawfirm.com', $hash]);
echo "Admin: admin@lawfirm.com / admin123<br>";

// Categories
$cats = [
    ['Tax Law','ٹیکس قانون','tax-law','fa-file-invoice-dollar'],
    ['Civil Law','دیوانی قانون','civil-law','fa-balance-scale'],
    ['Criminal Law','فوجداری قانون','criminal-law','fa-gavel'],
    ['Family Law','خاندانی قانون','family-law','fa-users'],
    ['Property Law','جائیداد کا قانون','property-law','fa-building'],
    ['Corporate Law','کارپوریٹ قانون','corporate-law','fa-briefcase'],
    ['Cyber Crime','سائبر کرائم','cyber-crime','fa-laptop-code'],
    ['Immigration Law','امیگریشن قانون','immigration-law','fa-passport'],
    ['Banking Law','بینکنگ قانون','banking-law','fa-university'],
    ['Intellectual Property','فکری املاک','intellectual-property','fa-lightbulb'],
    ['Labor Law','مزدور قانون','labor-law','fa-hard-hat'],
    ['Constitutional Law','آئینی قانون','constitutional-law','fa-landmark'],
    ['Anti-Corruption','اینٹی کرپشن','anti-corruption','fa-shield-alt'],
    ['Contract Law','معاہدے کا قانون','contract-law','fa-file-signature'],
    ['Environmental Law','ماحولیاتی قانون','environmental-law','fa-leaf'],
    ['Insurance Law','انشورنس قانون','insurance-law','fa-shield-alt'],
    ['Medical Law','طبی قانون','medical-law','fa-user-md'],
    ['Media Law','میڈیا قانون','media-law','fa-newspaper'],
    ['Consumer Protection','صارف تحفظ','consumer-protection','fa-shopping-cart'],
    ['Election Law','الیکشن قانون','election-law','fa-vote-yea'],
    ['Energy Law','توانائی قانون','energy-law','fa-bolt'],
    ['Aviation Law','ایوی ایشن قانون','aviation-law','fa-plane'],
    ['Maritime Law','سمندری قانون','maritime-law','fa-ship'],
    ['Tax Appeals','ٹیکس اپیلز','tax-appeals','fa-file-alt'],
    ['Customs Law','کسٹم قانون','customs-law','fa-box'],
    ['NGO Law','این جی او قانون','ngo-law','fa-hand-holding-heart'],
    ['Education Law','تعلیمی قانون','education-law','fa-graduation-cap'],
    ['Real Estate','ریئل اسٹیٹ','real-estate','fa-home'],
    ['Trust & Estates','ٹرسٹ و اسٹیٹس','trust-estates','fa-file-contract'],
    ['Arbitration','ثالثی','arbitration','fa-handshake'],
    ['Human Rights','انسانی حقوق','human-rights','fa-fist-raised'],
    ['Defamation Law','توہین قانون','defamation-law','fa-comment-slash'],
];
$stmt = $pdo->prepare("INSERT IGNORE INTO case_categories (name_en, name_ur, slug, icon, sort_order, status) VALUES (?,?,?,?,?,'active')");
foreach ($cats as $i => $c) $stmt->execute([$c[0],$c[1],$c[2],$c[3],$i+1]);
echo "32 categories seeded!<br>";

// Settings with correct contact info
$settings = [
    ['site_name','Pakistan Law Associates'],
    ['site_name_urdu','پاکستان لا ایسوسی ایٹس'],
    ['site_tagline','Justice Delivered with Excellence'],
    ['site_tagline_urdu','انصاف عمدگی کے ساتھ'],
    ['contact_phone','+92-346-7356250'],
    ['contact_phone2','+92-346-7356250'],
    ['contact_email','ranajamshaidaslamsaifi@gmail.com'],
    ['whatsapp_number','923467356250'],
    ['hours_weekdays','9:00 AM - 6:00 PM'],
    ['hours_saturday','10:00 AM - 2:00 PM'],
    ['hours_sunday','Closed'],
    ['contact_address','Lahore, Punjab, Pakistan'],
    ['footer_text_en','Pakistan Law Associates is a premier law firm providing comprehensive legal services across Pakistan.'],
    ['footer_text_ur','پاکستان لا ایسوسی ایٹس ایک اعلیٰ ترین لا فرم ہے جو پاکستان بھر میں جامع قانونی خدمات فراہم کرتی ہے۔'],
    ['social_facebook','#'],
    ['social_twitter','#'],
    ['social_instagram','#'],
    ['social_linkedin','#'],
    ['social_youtube','#'],
    ['seo_title','Pakistan Law Associates - Expert Legal Services'],
    ['seo_description','Leading law firm in Pakistan. Tax, Civil, Criminal, Family, Corporate Law and 30+ practice areas.'],
    ['seo_keywords','law firm pakistan, lawyer lahore, tax law, civil law, criminal law, family lawyer'],
];
$stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)");
foreach ($settings as $s) $stmt->execute($s);
echo "Settings seeded!<br>";

file_put_contents(__DIR__ . '/config/installed.php', '<?php return true;');
echo "<br><strong>Setup complete!</strong><br>";
echo "Admin Login: <a href='/admin/login.php'>Click here</a><br>";
echo "Email: admin@lawfirm.com | Password: admin123";
