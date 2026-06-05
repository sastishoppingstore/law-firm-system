<?php
/**
 * Application Configuration
 * Central configuration for the Law Firm Management System
 */
return [
    // Database Settings
    'db_host' => 'sdb-j.hosting.stackcp.net',
    'db_name' => 'lawfirm-3139300760',
    'db_user' => 'lawfirm-3139300760',
    'db_pass' => 'Wafa@1122',
    
    // Application Settings
    'site_name' => 'Pakistan Law Associates',
    'site_name_urdu' => 'پاکستان لا ایسوسی ایٹس',
    'site_tagline' => 'Justice Delivered with Excellence',
    'site_tagline_urdu' => 'انصاف عمدگی کے ساتھ',
    'admin_email' => 'admin@lawfirm.com',
    'timezone' => 'Asia/Karachi',
    
    // URLs
    'base_url' => '', // Auto-detected if empty
    'admin_url' => '/admin',
    
    // Security
    'session_name' => 'LAWFIRM_SESSID',
    'csrf_token_name' => 'csrf_token',
    'login_attempts' => 5,
    'lockout_time' => 900, // 15 minutes
    
    // Features
    'enable_urdu' => true,
    'enable_whatsapp' => true,
    'whatsapp_number' => '+923467356250',
    'enable_email' => true,
    
    // Pagination
    'records_per_page' => 10,
    
    // Upload Settings
    'max_upload_size' => 5242880, // 5MB
    'allowed_extensions' => ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx'],
];
?>
