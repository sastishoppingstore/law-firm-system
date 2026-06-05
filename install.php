<?php
/**
 * Law Firm Management System - Automatic Installer
 * Creates database tables and initial data
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Check if already installed
if (file_exists(__DIR__ . '/config/installed.php') && !isset($_GET['force'])) {
    die('<div style="text-align:center; padding:50px; font-family:Arial;">
        <h2 style="color: #1a365d;">Already Installed</h2>
        <p>The system is already installed. If you want to reinstall, please remove the <code>config/installed.php</code> file first.</p>
        <a href="/" style="color: #c9a227;">Go to Website</a> | 
        <a href="/admin/login.php" style="color: #c9a227;">Admin Login</a>
    </div>');
}

$step = $_GET['step'] ?? 1;
$error = '';
$success = '';

// Step 1: Database Configuration
if ($step == 1 && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $dbHost = $_POST['db_host'] ?? 'localhost';
    $dbName = $_POST['db_name'] ?? '';
    $dbUser = $_POST['db_user'] ?? '';
    $dbPass = $_POST['db_pass'] ?? '';
    
    // Test connection
    try {
        $pdo = new PDO("mysql:host={$dbHost};charset=utf8mb4", $dbUser, $dbPass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        
        // Create database if not exists
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        
        // Save configuration
        $configContent = "<?php\nreturn [\n    'db_host' => '{$dbHost}',\n    'db_name' => '{$dbName}',\n    'db_user' => '{$dbUser}',\n    'db_pass' => '{$dbPass}',\n];\n";
        
        if (file_put_contents(__DIR__ . '/config/config.php', $configContent)) {
            $_SESSION['db_config'] = compact('dbHost', 'dbName', 'dbUser', 'dbPass');
            header('Location: install.php?step=2');
            exit;
        } else {
            $error = 'Failed to write configuration file. Please check directory permissions.';
        }
    } catch (PDOException $e) {
        $error = 'Database connection failed: ' . $e->getMessage();
    }
}

// Step 2: Create Tables
if ($step == 2) {
    if (!isset($_SESSION['db_config'])) {
        header('Location: install.php?step=1');
        exit;
    }
    
    $db = $_SESSION['db_config'];
    
    try {
        $pdo = new PDO("mysql:host={$db['dbHost']};dbname={$db['dbName']};charset=utf8mb4", $db['dbUser'], $db['dbPass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        
        // Read and execute SQL
        $sql = getSchemaSQL();
        $pdo->exec($sql);
        
        $success = 'Database tables created successfully!';
        header('Location: install.php?step=3');
        exit;
        
    } catch (PDOException $e) {
        $error = 'Failed to create tables: ' . $e->getMessage();
    }
}

// Step 3: Create Admin Account & Seed Data
if ($step == 3 && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $siteName = $_POST['site_name'] ?? 'Pakistan Law Associates';
    $siteNameUrdu = $_POST['site_name_urdu'] ?? 'پاکستان لا ایسوسی ایٹس';
    $adminName = $_POST['admin_name'] ?? '';
    $adminEmail = $_POST['admin_email'] ?? '';
    $adminPassword = $_POST['admin_password'] ?? '';
    
    if (empty($adminName) || empty($adminEmail) || empty($adminPassword) || strlen($adminPassword) < 6) {
        $error = 'Please fill all fields. Password must be at least 6 characters.';
    } else {
        try {
            $db = $_SESSION['db_config'];
            $pdo = new PDO("mysql:host={$db['dbHost']};dbname={$db['dbName']};charset=utf8mb4", $db['dbUser'], $db['dbPass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);
            
            // Create admin user
            $passwordHash = password_hash($adminPassword, PASSWORD_BCRYPT, ['cost' => 12]);
            
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, status, created_at) VALUES (?, ?, ?, 'admin', 'active', NOW())");
            $stmt->execute([$adminName, $adminEmail, $passwordHash]);
            
            // Seed default categories
            seedCategories($pdo);
            
            // Seed default settings
            seedSettings($pdo, $siteName, $siteNameUrdu);
            
            // Create installed flag
            file_put_contents(__DIR__ . '/config/installed.php', '<?php return true;');
            
            $success = 'Installation completed successfully!';
            header('Location: install.php?step=4');
            exit;
            
        } catch (Exception $e) {
            $error = 'Failed to create admin: ' . $e->getMessage();
        }
    }
}

// Step 4: Success
if ($step == 4) {
    // Clear session
    unset($_SESSION['db_config']);
}

/**
 * Get complete database schema SQL
 */
function getSchemaSQL() {
    return "
-- Enable UTF8MB4
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Users table (Admin & Staff)
CREATE TABLE IF NOT EXISTS `users` (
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
  UNIQUE KEY `email` (`email`),
  KEY `role` (`role`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Case Categories table (30+ types)
CREATE TABLE IF NOT EXISTS `case_categories` (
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
  UNIQUE KEY `slug` (`slug`),
  KEY `status` (`status`),
  KEY `sort_order` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Case Details table (Urdu/English content)
CREATE TABLE IF NOT EXISTS `case_details` (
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
  KEY `status` (`status`),
  CONSTRAINT `fk_case_details_category` FOREIGN KEY (`category_id`) REFERENCES `case_categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Appointments table
CREATE TABLE IF NOT EXISTS `appointments` (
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
  KEY `status` (`status`),
  KEY `preferred_date` (`preferred_date`),
  KEY `case_type` (`case_type`),
  CONSTRAINT `fk_appointments_category` FOREIGN KEY (`case_type`) REFERENCES `case_categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_appointments_assigned` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Clients table
CREATE TABLE IF NOT EXISTS `clients` (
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
  UNIQUE KEY `phone` (`phone`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Messages table (Contact form)
CREATE TABLE IF NOT EXISTS `messages` (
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
  PRIMARY KEY (`id`),
  KEY `status` (`status`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Settings table
CREATE TABLE IF NOT EXISTS `settings` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` longtext,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
";
}

/**
 * Seed default categories
 */
function seedCategories($pdo) {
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
    
    $stmt = $pdo->prepare("INSERT IGNORE INTO case_categories (name_en, name_ur, slug, description_en, description_ur, icon, color, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'active')");
    
    $count = 0;
    foreach ($categories as $cat) {
        $descEn = 'Expert legal services for ' . $cat['name_en'] . ' matters in Pakistan.';
        $descUr = 'پاکستان میں ' . $cat['name_ur'] . ' کے معاملات کے لیے ماہرانہ قانونی خدمات۔';
        $stmt->execute([$cat['name_en'], $cat['name_ur'], $cat['slug'], $descEn, $descUr, $cat['icon'], $cat['color'], ++$count]);
    }
}

/**
 * Seed default settings
 */
function seedSettings($pdo, $siteName, $siteNameUrdu) {
    $defaults = [
        ['site_name', $siteName],
        ['site_name_urdu', $siteNameUrdu],
        ['site_tagline', 'Justice Delivered with Excellence'],
        ['site_tagline_urdu', 'انصاف عمدگی کے ساتھ'],
        ['contact_address', 'Suite 404, 4th Floor, Al-Hafeez Heights, Gulberg III, Lahore, Pakistan'],
        ['contact_phone', '+92-300-1234567'],
        ['contact_phone2', '+92-42-35781234'],
        ['contact_email', 'info@pakistanlaw.com'],
        ['whatsapp_number', '+923001234567'],
        ['social_facebook', 'https://facebook.com/pakistanlaw'],
        ['social_twitter', 'https://twitter.com/pakistanlaw'],
        ['social_instagram', 'https://instagram.com/pakistanlaw'],
        ['social_linkedin', 'https://linkedin.com/company/pakistanlaw'],
        ['social_youtube', 'https://youtube.com/pakistanlaw'],
        ['seo_title', $siteName . ' - Expert Legal Services in Pakistan'],
        ['seo_description', 'Leading law firm in Pakistan specializing in Tax, Civil, Criminal, Family, Corporate Law and 30+ practice areas. Free consultation available.'],
        ['seo_keywords', 'law firm pakistan, lawyer lahore, best lawyers, tax law, civil law, criminal law, family lawyer, corporate law'],
        ['hours_weekdays', '9:00 AM - 6:00 PM'],
        ['hours_saturday', '10:00 AM - 2:00 PM'],
        ['hours_sunday', 'Closed'],
        ['footer_text_en', $siteName . ' is a premier law firm providing comprehensive legal services across Pakistan.'],
        ['footer_text_ur', 'پاکستان لا ایسوسی ایٹس ایک اعلیٰ ترین لا فرم ہے جو پاکستان بھر میں جامع قانونی خدمات فراہم کرتی ہے۔'],
    ];
    
    $stmt = $pdo->prepare("INSERT IGNORE INTO settings (setting_key, setting_value) VALUES (?, ?)");
    foreach ($defaults as $setting) {
        $stmt->execute($setting);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Install - Law Firm Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #1a365d 0%, #2c5282 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .install-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 600px;
            overflow: hidden;
        }
        .install-header {
            background: linear-gradient(135deg, #1a365d 0%, #2c5282 100%);
            color: white;
            padding: 35px;
            text-align: center;
        }
        .install-header h2 { margin: 0; font-weight: 700; }
        .install-header p { margin: 10px 0 0; opacity: 0.8; }
        .install-body { padding: 35px; }
        .step-indicator {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 25px;
        }
        .step-dot {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: #e2e8f0;
            color: #94a3b8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
        }
        .step-dot.active {
            background: linear-gradient(135deg, #c9a227 0%, #d4af37 100%);
            color: white;
        }
        .step-dot.completed {
            background: #22c55e;
            color: white;
        }
        .form-control-install {
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 14px;
        }
        .form-control-install:focus {
            border-color: #c9a227;
            box-shadow: 0 0 0 3px rgba(201, 162, 39, 0.1);
        }
        .btn-install {
            background: linear-gradient(135deg, #c9a227 0%, #d4af37 100%);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
        }
        .btn-install:hover { color: white; }
    </style>
</head>
<body>
    <div class="install-card">
        <div class="install-header">
            <i class="fas fa-balance-scale fa-2x mb-3" style="color: #d4af37;"></i>
            <h2>Law Firm System</h2>
            <p>Installation Wizard</p>
        </div>
        <div class="install-body">
            <!-- Step Indicator -->
            <div class="step-indicator">
                <div class="step-dot <?php echo $step >= 1 ? ($step > 1 ? 'completed' : 'active') : ''; ?>">1</div>
                <div class="step-dot <?php echo $step >= 2 ? ($step > 2 ? 'completed' : 'active') : ''; ?>">2</div>
                <div class="step-dot <?php echo $step >= 3 ? ($step > 3 ? 'completed' : 'active') : ''; ?>">3</div>
                <div class="step-dot <?php echo $step >= 4 ? 'active' : ''; ?>">4</div>
            </div>
            
            <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if ($step == 1): ?>
            <!-- Step 1: Database Config -->
            <h5 class="mb-3">Database Configuration</h5>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Database Host</label>
                    <input type="text" name="db_host" class="form-control form-control-install" value="localhost" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Database Name *</label>
                    <input type="text" name="db_name" class="form-control form-control-install" placeholder="law_firm_db" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Database User *</label>
                    <input type="text" name="db_user" class="form-control form-control-install" placeholder="root" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Database Password</label>
                    <input type="password" name="db_pass" class="form-control form-control-install" placeholder="Leave blank if no password">
                </div>
                <button type="submit" class="btn btn-install">Continue <i class="fas fa-arrow-right ms-2"></i></button>
            </form>
            
            <?php elseif ($step == 2): ?>
            <!-- Step 2: Creating Tables -->
            <div class="text-center py-4">
                <div class="spinner-border text-primary mb-3" role="status"></div>
                <h5>Creating Database Tables...</h5>
                <p class="text-muted">Please wait while we set up your database.</p>
                <script>setTimeout(() => window.location.href = 'install.php?step=3', 1500);</script>
            </div>
            
            <?php elseif ($step == 3): ?>
            <!-- Step 3: Admin Account -->
            <h5 class="mb-3">Site & Admin Configuration</h5>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Website Name (English)</label>
                    <input type="text" name="site_name" class="form-control form-control-install" value="Pakistan Law Associates" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Website Name (Urdu)</label>
                    <input type="text" name="site_name_urdu" class="form-control form-control-install" dir="rtl" value="پاکستان لا ایسوسی ایٹس">
                </div>
                <hr class="my-4">
                <div class="mb-3">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Admin Name *</label>
                    <input type="text" name="admin_name" class="form-control form-control-install" placeholder="John Doe" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Admin Email *</label>
                    <input type="email" name="admin_email" class="form-control form-control-install" placeholder="admin@example.com" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="font-size: 13px; font-weight: 500;">Admin Password *</label>
                    <input type="password" name="admin_password" class="form-control form-control-install" placeholder="Min 6 characters" required minlength="6">
                </div>
                <button type="submit" class="btn btn-install">Complete Installation <i class="fas fa-check ms-2"></i></button>
            </form>
            
            <?php elseif ($step == 4): ?>
            <!-- Step 4: Success -->
            <div class="text-center py-4">
                <div class="mb-3" style="width: 70px; height: 70px; background: #d1fae5; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                    <i class="fas fa-check fa-2x text-success"></i>
                </div>
                <h4 class="text-success">Installation Complete!</h4>
                <p class="text-muted">Your Law Firm Management System is ready to use.</p>
                
                <div class="alert alert-warning text-start mt-4" style="font-size: 13px;">
                    <strong><i class="fas fa-exclamation-triangle me-2"></i>Important:</strong> For security reasons, please delete the <code>install.php</code> file from your server.
                </div>
                
                <div class="d-grid gap-2 mt-4">
                    <a href="/" class="btn btn-install"><i class="fas fa-globe me-2"></i>View Website</a>
                    <a href="/admin/login.php" class="btn btn-outline-primary"><i class="fas fa-cog me-2"></i>Admin Login</a>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
