<!DOCTYPE html>
<html>
<head>
<title>Setup - Law Firm</title>
<style>
body{font-family:Arial;max-width:800px;margin:50px auto;padding:20px;background:#f5f5f5}
.box{background:white;padding:30px;border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,0.1)}
h1{color:#1a365d;margin-bottom:20px}
.btn{background:#c9a227;color:white;padding:12px 30px;border:none;border-radius:5px;cursor:pointer;font-size:16px;text-decoration:none;display:inline-block}
.btn:hover{background:#b8941f}
.success{color:green;margin:10px 0}
.error{color:red;margin:10px 0}
pre{background:#f0f0f0;padding:15px;border-radius:5px;overflow-x:auto}
</style>
</head>
<body>
<div class="box">
<h1>🏛️ Law Firm Setup</h1>
<?php
if(isset($_GET['run'])){
try{
$pdo=new PDO('mysql:host=sql307.infinityfree.com;dbname=if0_41843965_lawfirm;charset=utf8mb4','if0_41843965','Samina111',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
echo"<p class='success'>✓ Database connected</p>";
$tables=$pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
if(empty($tables)){
echo"<p>Creating tables...</p>";
$sqls=["CREATE TABLE users(id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100),email VARCHAR(100) UNIQUE,phone VARCHAR(20),password VARCHAR(255),role ENUM('admin','staff') DEFAULT 'staff',status ENUM('active','inactive') DEFAULT 'active',last_login DATETIME,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4","CREATE TABLE case_categories(id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,name_en VARCHAR(100),name_ur VARCHAR(100),slug VARCHAR(100) UNIQUE,description_en TEXT,description_ur TEXT,icon VARCHAR(50) DEFAULT 'fa-gavel',color VARCHAR(20) DEFAULT '#1a365d',sort_order INT DEFAULT 0,status ENUM('active','inactive') DEFAULT 'active',meta_title VARCHAR(200),meta_description TEXT,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4","CREATE TABLE case_details(id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,category_id INT UNSIGNED NOT NULL,title_en VARCHAR(200),title_ur VARCHAR(200),content_en LONGTEXT,content_ur LONGTEXT,process_steps_en JSON,process_steps_ur JSON,required_documents_en JSON,required_documents_ur JSON,faq_en JSON,faq_ur JSON,meta_tags VARCHAR(255),views_count INT DEFAULT 0,status ENUM('active','inactive') DEFAULT 'active',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,UNIQUE KEY(category_id))ENGINE=InnoDB DEFAULT CHARSET=utf8mb4","CREATE TABLE appointments(id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,client_name VARCHAR(100),client_phone VARCHAR(20),client_email VARCHAR(100),case_type INT UNSIGNED,preferred_date DATE,preferred_time VARCHAR(10),notes TEXT,status ENUM('pending','approved','completed','cancelled') DEFAULT 'pending',admin_notes TEXT,assigned_to INT UNSIGNED,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4","CREATE TABLE clients(id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100),email VARCHAR(100),phone VARCHAR(20),address TEXT,city VARCHAR(50),cnic VARCHAR(20),password VARCHAR(255),status ENUM('active','inactive') DEFAULT 'active',notes TEXT,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4","CREATE TABLE messages(id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100),email VARCHAR(100),phone VARCHAR(20),subject VARCHAR(200),message TEXT,status ENUM('unread','read','replied') DEFAULT 'unread',admin_reply TEXT,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4","CREATE TABLE settings(id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,setting_key VARCHAR(100) UNIQUE,setting_value LONGTEXT,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"];
foreach($sqls as $sql)$pdo->exec($sql);
echo"<p class='success'>✓ Tables created</p>";
$hash=password_hash('admin123',PASSWORD_BCRYPT,['cost'=>12]);
$pdo->prepare("INSERT IGNORE INTO users(name,email,password,role,status)VALUES(?,?,?,'admin','active')")->execute(['Admin','admin@lawfirm.com',$hash]);
echo"<p class='success'>✓ Admin user created</p>";
$cats=[['Tax Law','ٹیکس قانون','tax-law','fa-file-invoice-dollar'],['Civil Law','دیوانی قانون','civil-law','fa-balance-scale'],['Criminal Law','فوجداری قانون','criminal-law','fa-gavel'],['Family Law','خاندانی قانون','family-law','fa-users'],['Property Law','جائیداد کا قانون','property-law','fa-building'],['Corporate Law','کارپوریٹ قانون','corporate-law','fa-briefcase'],['Cyber Crime','سائبر کرائم','cyber-crime','fa-laptop-code'],['Immigration Law','امیگریشن قانون','immigration-law','fa-passport'],['Banking Law','بینکنگ قانون','banking-law','fa-university'],['Intellectual Property','فکری املاک','intellectual-property','fa-lightbulb'],['Labor Law','مزدور قانون','labor-law','fa-hard-hat'],['Constitutional Law','آئینی قانون','constitutional-law','fa-landmark'],['Anti-Corruption','اینٹی کرپشن','anti-corruption','fa-shield-alt'],['Contract Law','معاہدے کا قانون','contract-law','fa-file-signature'],['Environmental Law','ماحولیاتی قانون','environmental-law','fa-leaf'],['Insurance Law','انشورنس قانون','insurance-law','fa-shield-alt'],['Medical Law','طبی قانون','medical-law','fa-user-md'],['Media Law','میڈیا قانون','media-law','fa-newspaper'],['Consumer Protection','صارف تحفظ','consumer-protection','fa-shopping-cart'],['Election Law','الیکشن قانون','election-law','fa-vote-yea'],['Energy Law','توانائی قانون','energy-law','fa-bolt'],['Aviation Law','ایوی ایشن قانون','aviation-law','fa-plane'],['Maritime Law','سمندری قانون','maritime-law','fa-ship'],['Tax Appeals','ٹیکس اپیلز','tax-appeals','fa-file-alt'],['Customs Law','کسٹم قانون','customs-law','fa-box'],['NGO Law','این جی او قانون','ngo-law','fa-hand-holding-heart'],['Education Law','تعلیمی قانون','education-law','fa-graduation-cap'],['Real Estate','ریئل اسٹیٹ','real-estate','fa-home'],['Trust & Estates','ٹرسٹ و اسٹیٹس','trust-estates','fa-file-contract'],['Arbitration','ثالثی','arbitration','fa-handshake'],['Human Rights','انسانی حقوق','human-rights','fa-fist-raised'],['Defamation Law','توہین قانون','defamation-law','fa-comment-slash']];
$stmt=$pdo->prepare("INSERT IGNORE INTO case_categories(name_en,name_ur,slug,icon,sort_order,status)VALUES(?,?,?,?,?,'active')");
foreach($cats as $i=>$c)$stmt->execute([$c[0],$c[1],$c[2],$c[3],$i+1]);
echo"<p class='success'>✓ 32 categories added</p>";
$settings=[['site_name','Pakistan Law Associates'],['site_name_urdu','پاکستان لا ایسوسی ایٹس'],['site_tagline','Justice Delivered with Excellence'],['site_tagline_urdu','انصاف عمدگی کے ساتھ'],['contact_phone','+92-346-7356250'],['contact_phone2','+92-346-7356250'],['contact_email','ranajamshaidaslamsaifi@gmail.com'],['whatsapp_number','923467356250'],['hours_weekdays','9:00 AM - 6:00 PM'],['hours_saturday','10:00 AM - 2:00 PM'],['hours_sunday','Closed'],['contact_address','Lahore, Punjab, Pakistan'],['footer_text_en','Pakistan Law Associates is a premier law firm providing comprehensive legal services across Pakistan.'],['footer_text_ur','پاکستان لا ایسوسی ایٹس ایک اعلیٰ ترین لا فرم ہے جو پاکستان بھر میں جامع قانونی خدمات فراہم کرتی ہے۔'],['social_facebook','#'],['social_twitter','#'],['social_instagram','#'],['social_linkedin','#'],['social_youtube','#'],['seo_title','Pakistan Law Associates - Expert Legal Services'],['seo_description','Leading law firm in Pakistan. Tax, Civil, Criminal, Family, Corporate Law and 30+ practice areas.'],['seo_keywords','law firm pakistan, lawyer lahore, tax law, civil law, criminal law, family lawyer']];
$stmt=$pdo->prepare("INSERT INTO settings(setting_key,setting_value)VALUES(?,?)ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)");
foreach($settings as $s)$stmt->execute($s);
echo"<p class='success'>✓ Settings configured</p>";
file_put_contents(__DIR__.'/config/installed.php','<?php return true;');
echo"<h2 style='color:green'>✅ Setup Complete!</h2>";
echo"<p><strong>Admin Login:</strong></p>";
echo"<pre>Email: admin@lawfirm.com\nPassword: admin123</pre>";
echo"<p><a href='/admin/login.php' class='btn'>Go to Admin Panel</a></p>";
}else{
echo"<p class='success'>✓ Tables already exist (".count($tables)." tables)</p>";
$admin=$pdo->query("SELECT email FROM users WHERE role='admin' LIMIT 1")->fetch();
echo"<p><strong>Admin:</strong> ".($admin?$admin['email']:'Not found')."</p>";
echo"<p><a href='/admin/login.php' class='btn'>Go to Admin Panel</a> <a href='/' class='btn'>View Website</a></p>";
}
}catch(Exception $e){
echo"<p class='error'>✗ Error: ".$e->getMessage()."</p>";
}
}else{
echo"<p>Click the button below to setup the database:</p>";
echo"<p><a href='?run=1' class='btn'>Run Setup</a></p>";
}
?>
</div>
</body>
</html>
