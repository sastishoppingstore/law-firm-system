<?php
/**
 * Appointment Booking API
 * AJAX endpoint for appointment form submission
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/Security.php';
require_once __DIR__ . '/../includes/Session.php';
require_once __DIR__ . '/../models/Appointment.php';
require_once __DIR__ . '/../models/Client.php';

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
    $appointment = new Appointment();
    $clientModel = new Client();
    
    // Sanitize and validate input
    $clientName = Security::sanitize($_POST['client_name'] ?? '', 'string');
    $clientPhone = Security::sanitize($_POST['client_phone'] ?? '', 'string');
    $clientEmail = !empty($_POST['client_email']) ? Security::sanitize($_POST['client_email'], 'email') : null;
    $caseType = intval($_POST['case_type'] ?? 0);
    $preferredDate = Security::sanitize($_POST['preferred_date'] ?? '', 'string');
    $preferredTime = Security::sanitize($_POST['preferred_time'] ?? '', 'string');
    $notes = Security::sanitize($_POST['notes'] ?? '', 'string');
    
    // Validation
    $errors = [];
    
    if (empty($clientName) || strlen($clientName) < 3) {
        $errors[] = 'Please enter a valid name (at least 3 characters).';
    }
    
    if (empty($clientPhone) || !preg_match('/^03[0-9]{9}$/', $clientPhone)) {
        $errors[] = 'Please enter a valid Pakistani mobile number (03XXXXXXXXX).';
    }
    
    if ($caseType <= 0) {
        $errors[] = 'Please select a case type.';
    }
    
    if (empty($preferredDate)) {
        $errors[] = 'Please select a preferred date.';
    } elseif (strtotime($preferredDate) < strtotime(date('Y-m-d'))) {
        $errors[] = 'Preferred date cannot be in the past.';
    }
    
    if (empty($preferredTime)) {
        $errors[] = 'Please select a preferred time.';
    }
    
    if (!empty($clientEmail) && !filter_var($clientEmail, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    
    if (!empty($errors)) {
        echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
        exit;
    }
    
    // Create appointment data
    $data = [
        'client_name' => $clientName,
        'client_phone' => $clientPhone,
        'client_email' => $clientEmail,
        'case_type' => $caseType,
        'preferred_date' => $preferredDate,
        'preferred_time' => $preferredTime,
        'notes' => $notes,
        'status' => 'pending'
    ];
    
    // Save appointment
    $appointmentId = $appointment->create($data);
    
    if ($appointmentId) {
        // Create client record from appointment
        try {
            $clientModel->createFromAppointment([
                'client_name' => $clientName,
                'client_phone' => $clientPhone,
                'client_email' => $clientEmail
            ]);
        } catch (Exception $e) {
            // Non-critical error, log but don't fail
            error_log('Client creation failed: ' . $e->getMessage());
        }
        
        echo json_encode([
            'success' => true, 
            'message' => Session::isUrdu() ? 'ملاقات کامیابی سے بک ہو گئی! ہم جلد ہی آپ سے رابطہ کریں گے۔' : 'Appointment booked successfully! We will contact you soon.',
            'appointment_id' => $appointmentId
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to book appointment. Please try again.']);
    }
    
} catch (Exception $e) {
    error_log('Appointment booking error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred. Please try again later.']);
}
?>
