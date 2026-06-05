<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<pre>";

echo "1. Loading database...\n";
require_once __DIR__ . '/../config/database.php';

echo "2. Loading BaseModel...\n";
require_once __DIR__ . '/../models/BaseModel.php';

echo "3. Loading Security...\n";
require_once __DIR__ . '/../includes/Security.php';

echo "4. Loading Session...\n";
require_once __DIR__ . '/../includes/Session.php';
Session::init();

echo "5. Session check - isAdmin: " . (Session::isAdmin() ? 'YES' : 'NO') . "\n";
echo "   user_id: " . ($_SESSION['user_id'] ?? 'NOT SET') . "\n";
echo "   user_role: " . ($_SESSION['user_role'] ?? 'NOT SET') . "\n";

echo "6. Loading Language...\n";
require_once __DIR__ . '/../includes/Language.php';

echo "7. Loading Settings...\n";
require_once __DIR__ . '/../models/Settings.php';
$s = new Settings();
echo "   Site: " . $s->getSiteName() . "\n";

echo "8. Loading Message...\n";
require_once __DIR__ . '/../models/Message.php';
$m = new Message();
echo "   Unread: " . $m->count("status='unread'") . "\n";

echo "9. Loading Appointment...\n";
require_once __DIR__ . '/../models/Appointment.php';
$a = new Appointment();
echo "   Stats: "; print_r($a->getStats());

echo "10. Loading Client...\n";
require_once __DIR__ . '/../models/Client.php';
$c = new Client();
echo "    Stats: "; print_r($c->getStats());

echo "11. Loading Category...\n";
require_once __DIR__ . '/../models/Category.php';
$cat = new Category();
echo "    Count: " . count($cat->getActive()) . "\n";

echo "\nALL OK!\n";
echo "</pre>";
echo "<a href='/admin/dashboard.php'>Go to Dashboard</a>";
?>
