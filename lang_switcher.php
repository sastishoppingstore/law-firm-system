<?php
/**
 * Language Switcher
 * Handles language toggle between English and Urdu
 */
require_once __DIR__ . '/includes/Session.php';

Session::init();

$lang = $_GET['lang'] ?? 'en';
if (in_array($lang, ['en', 'ur'])) {
    Session::setLanguage($lang);
}

// Redirect back
$redirect = $_SERVER['HTTP_REFERER'] ?? '/';
header('Location: ' . $redirect);
exit;
?>
