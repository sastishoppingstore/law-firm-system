<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Start session exactly like login.php does
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_samesite', 'Strict');
ini_set('session.gc_maxlifetime', 3600);
session_name('LAWFIRM_SESSID');
session_start();

$action = $_GET['action'] ?? '';

if ($action === 'set') {
    $_SESSION['user_id'] = 1;
    $_SESSION['user_role'] = 'admin';
    $_SESSION['user_name'] = 'Admin';
    echo "Session SET. ID: " . session_id() . "<br>";
    echo "<a href='?action=check'>Check Session</a>";
} elseif ($action === 'check') {
    echo "Session ID: " . session_id() . "<br>";
    echo "user_id: " . ($_SESSION['user_id'] ?? 'NOT SET') . "<br>";
    echo "user_role: " . ($_SESSION['user_role'] ?? 'NOT SET') . "<br>";
    if (isset($_SESSION['user_id'])) {
        echo "<h3 style='color:green'>✓ Session is WORKING!</h3>";
        echo "<a href='/admin/login.php'>Go to Admin Login</a>";
    } else {
        echo "<h3 style='color:red'>✗ Session NOT saving!</h3>";
        echo "Cookie: " . (isset($_COOKIE['LAWFIRM_SESSID']) ? $_COOKIE['LAWFIRM_SESSID'] : 'NO COOKIE') . "<br>";
    }
} else {
    echo "Session ID: " . session_id() . "<br>";
    echo "Existing data: "; print_r($_SESSION); echo "<br>";
    echo "<a href='?action=set'>Set Session</a>";
}
?>
