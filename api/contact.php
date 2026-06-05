<?php
/**
 * Contact Form API
 * AJAX endpoint for contact form submission
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/Security.php';
require_once __DIR__ . '/../includes/Session.php';
require_once __DIR__ . '/../models/Message.php';

Session::init();
header('Content-Type: application/json');

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Validate CSRF token
$csrfToken = $_POST['csrf_token'] ?? '';
if (!Security::validateToken($csrfToken)) {
    echo json_encode(['success' => false, 'message' => 'Invalid security token. Please refresh the page and try again.']);
    exit;
}

try {
    $message = new Message();
    
    // Sanitize and validate input
    $name = Security::sanitize($_POST['name'] ?? '', 'string');
    $email = Security::sanitize($_POST['email'] ?? '', 'email');
    $phone = !empty($_POST['phone']) ? Security::sanitize($_POST['phone'], 'string') : null;
    $subject = Security::sanitize($_POST['subject'] ?? '', 'string');
    $msgContent = Security::sanitize($_POST['message'] ?? '', 'string');
    
    // Validation
    $errors = [];
    
    if (empty($name) || strlen($name) < 2) {
        $errors[] = 'Please enter your name.';
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    
    if (empty($subject)) {
        $errors[] = 'Please enter a subject.';
    }
    
    if (empty($msgContent) || strlen($msgContent) < 10) {
        $errors[] = 'Please enter a message (at least 10 characters).';
    }
    
    if (!empty($errors)) {
        echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
        exit;
    }
    
    // Create message data
    $data = [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'subject' => $subject,
        'message' => $msgContent,
        'status' => 'unread'
    ];
    
    // Save message
    $messageId = $message->create($data);
    
    if ($messageId) {
        echo json_encode([
            'success' => true, 
            'message' => Session::isUrdu() ? 'پیغام کامیابی سے بھیج دیا گیا! ہم جلد ہی رابطہ کریں گے۔' : 'Message sent successfully! We will contact you soon.'
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to send message. Please try again.']);
    }
    
} catch (Exception $e) {
    error_log('Contact form error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred. Please try again later.']);
}
?>
