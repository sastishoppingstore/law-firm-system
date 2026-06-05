# Pakistan Law Associates - Law Firm Management System

A complete Law Firm Management System built with Core PHP, MySQL, Bootstrap 5, and vanilla JavaScript. Features 32+ case categories, Urdu language support with RTL, appointment booking, admin panel, and more.

## Features

### Frontend Website
- **Homepage** - Hero section, features, services overview, testimonials
- **Services Page** - All 32+ case categories with search
- **Case Detail Pages** - Full Urdu/English content, FAQs, process steps, required documents
- **Appointment Booking** - AJAX-based booking with date/time selection
- **Contact Page** - Contact form with map and business hours
- **About Page** - Company info, team, mission & vision

### Admin Panel
- **Dashboard** - Statistics, recent appointments, unread messages
- **Manage Appointments** - Full CRUD with status updates, filters, pagination
- **Manage Clients** - Client database with search
- **Manage Categories** - Add/edit/delete case categories
- **Case Details** - Edit Urdu/English content, FAQs, steps, documents
- **Messages** - View and reply to contact form submissions
- **Site Settings** - Change site name (from admin), contact info, social links, SEO

### Security
- SQL Injection protection (PDO prepared statements)
- XSS Protection (output encoding)
- CSRF Tokens on all forms
- Password hashing (bcrypt)
- Secure session management
- Rate limiting on login
- Security headers

### Languages
- English / Urdu toggle
- RTL support for Urdu
- All content stored in database for both languages
- Urdu font (Noto Nastaliq Urdu)

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache with mod_rewrite
- PDO PHP Extension
- mbstring PHP Extension

## Installation

### Method 1: Automatic Installation (Recommended)

1. Upload all files to your web server
2. Create a MySQL database (or let the installer create one)
3. Navigate to `http://yourdomain.com/install.php`
4. Follow the 4-step wizard:
   - Step 1: Enter database credentials
   - Step 2: Database tables are created automatically
   - Step 3: Set site name and create admin account
   - Step 4: Installation complete!

### Method 2: Manual Installation

1. Create a MySQL database
2. Import the SQL schema from `sql/schema.sql`
3. Edit `config/config.php` with your database credentials
4. Run `install.php` to seed initial data

## Default Admin Credentials

After installation, use the credentials you set during the installation process.

## File Structure

```
law-firm-system/
├── admin/                  # Admin panel files
│   ├── includes/           # Admin header/footer
│   ├── dashboard.php       # Admin dashboard
│   ├── appointments.php    # Manage appointments
│   ├── clients.php         # Manage clients
│   ├── categories.php      # Manage case categories
│   ├── case-details.php    # Manage case content (Urdu/English)
│   ├── messages.php        # Contact messages
│   ├── settings.php        # Site settings
│   ├── login.php           # Admin login
│   └── logout.php          # Admin logout
├── api/                    # AJAX API endpoints
│   ├── appointment.php     # Appointment booking API
│   └── contact.php         # Contact form API
├── assets/                 # Frontend assets
│   ├── css/
│   │   ├── style.css       # Main stylesheet
│   │   └── urdu.css        # Urdu/RTL styles
│   ├── js/
│   │   └── main.js         # Main JavaScript
│   └── uploads/            # Upload directory
├── config/                 # Configuration
│   ├── database.php        # Database class
│   └── config.php          # App config
├── controllers/            # Controllers (MVC)
├── includes/               # Core files
│   ├── Security.php        # Security helper
│   ├── Session.php         # Session manager
│   └── Language.php        # Language/translations
├── models/                 # Database models
│   ├── BaseModel.php       # Base model class
│   ├── User.php            # User model
│   ├── Category.php        # Category model
│   ├── CaseDetail.php      # Case detail model
│   ├── Appointment.php     # Appointment model
│   ├── Client.php          # Client model
│   ├── Message.php         # Message model
│   └── Settings.php        # Settings model
├── views/                  # View templates
│   └── frontend/           # Frontend templates
│       ├── header.php      # Site header
│       └── footer.php      # Site footer
├── .htaccess               # Apache config
├── index.php               # Homepage
├── services.php            # Services page
├── case.php                # Case detail page
├── about.php               # About page
├── contact.php             # Contact page
├── appointment.php         # Appointment page
├── install.php             # Installer
└── README.md               # This file
```

## Case Categories (32 Types)

1. Tax Law (ٹیکس قانون)
2. Civil Law (دیوانی قانون)
3. Criminal Law (فوجداری قانون)
4. Family Law (خاندانی قانون)
5. Property Law (جائیداد کا قانون)
6. Corporate Law (کارپوریٹ قانون)
7. Cyber Crime (سائبر کرائم)
8. Immigration Law (امیگریشن قانون)
9. Banking Law (بینکنگ قانون)
10. Intellectual Property (فکری املاک)
11. Labor Law (مزدور قانون)
12. Constitutional Law (آئینی قانون)
13. Anti-Corruption (اینٹی کرپشن)
14. Contract Law (معاہدے کا قانون)
15. Environmental Law (ماحولیاتی قانون)
16. Insurance Law (انشورنس قانون)
17. Medical Law (طبی قانون)
18. Media Law (میڈیا قانون)
19. Consumer Protection (صارف تحفظ)
20. Election Law (الیکشن قانون)
21. Energy Law (توانائی قانون)
22. Aviation Law (ایوی ایشن قانون)
23. Maritime Law (سمندری قانون)
24. Tax Appeals (ٹیکس اپیلز)
25. Customs Law (کسٹم قانون)
26. NGO Law (این جی او قانون)
27. Education Law (تعلیمی قانون)
28. Real Estate (ریئل اسٹیٹ)
29. Trust & Estates (ٹرسٹ و اسٹیٹس)
30. Arbitration (ثالثی)
31. Human Rights (انسانی حقوق)
32. Defamation Law (توہین قانون)

## Changing Site Name from Admin Panel

1. Login to admin panel
2. Go to **Site Settings**
3. Change "Site Name (English)" and "Site Name (Urdu)"
4. Click **Save All Settings**
5. Changes reflect immediately on the website

## License

This project is open-source and free to use for personal and commercial purposes.
