<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h3>Step 1: Session Test</h3>";
session_start();
echo "Session OK<br>";

echo "<h3>Step 2: Config Load</h3>";
$config = require_once __DIR__ . '/config/config.php';
echo "Config OK<br>";

echo "<h3>Step 3: Database Connect</h3>";
require_once __DIR__ . '/config/database.php';
try {
    $db = Database::getInstance()->getConnection();
    echo "DB OK<br>";
} catch(Exception $e) {
    echo "DB ERROR: " . $e->getMessage() . "<br>";
    die();
}

echo "<h3>Step 4: Security Class</h3>";
require_once __DIR__ . '/includes/Security.php';
echo "Security OK<br>";

echo "<h3>Step 5: Session Class</h3>";
require_once __DIR__ . '/includes/Session.php';
echo "Session Class OK<br>";

echo "<h3>Step 6: User Model</h3>";
require_once __DIR__ . '/models/BaseModel.php';
require_once __DIR__ . '/models/User.php';
echo "User Model OK<br>";

echo "<h3>Step 7: Settings Model</h3>";
require_once __DIR__ . '/models/Settings.php';
$s = new Settings();
echo "Settings OK - Site: " . $s->getSiteName() . "<br>";

echo "<h3>Step 8: Admin User Check</h3>";
$pdo = Database::getInstance()->getConnection();
$user = $pdo->query("SELECT id, email, role, status, password FROM users WHERE role='admin' LIMIT 1")->fetch();
if($user) {
    echo "Admin found: " . $user['email'] . " | Role: " . $user['role'] . " | Status: " . $user['status'] . "<br>";
    echo "Password hash exists: " . (strlen($user['password']) > 10 ? 'YES' : 'NO') . "<br>";
    echo "Password verify test: " . (password_verify('admin123', $user['password']) ? 'CORRECT' : 'WRONG') . "<br>";
} else {
    echo "NO ADMIN USER FOUND!<br>";
}

echo "<h3>Step 9: Login Simulation</h3>";
$userModel = new User();
$result = $userModel->authenticate('admin@lawfirm.com', 'admin123');
echo "Auth result: " . ($result ? "SUCCESS - User: " . $result['name'] : "FAILED") . "<br>";

echo "<h3>Step 10: Session isAdmin Check</h3>";
Session::init();
echo "isLoggedIn: " . (Session::isLoggedIn() ? 'YES' : 'NO') . "<br>";
echo "isAdmin: " . (Session::isAdmin() ? 'YES' : 'NO') . "<br>";

echo "<br><h2 style='color:green'>All checks done!</h2>";
echo "<a href='/admin/login.php'>Go to Admin Login</a>";
?>
