<?php
/**
 * Contact Form API Endpoint
 */

header('Content-Type: application/json');

// Include dependencies
require_once __DIR__ . '/includes/csrf.php';
require_once __DIR__ . '/includes/mail.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method Not Allowed']);
    exit;
}

// 1. Spam Prevention: Honeypot field check
// The frontend will have a hidden field named 'website' which should remain empty.
if (!empty($_POST['website'])) {
    // Treat as successful to spam bot, but don't send anything
    echo json_encode(['success' => true, 'message' => 'Thank you for your submission!']);
    exit;
}

// 2. Spam Prevention: Quick Submission Time Check
// If the form is submitted too fast (e.g. less than 1.5 seconds), it's likely a bot.
if (isset($_SESSION['form_load_time']) && (time() - $_SESSION['form_load_time'] < 1.5)) {
    echo json_encode(['success' => false, 'message' => 'Submission failed. Please try again.']);
    exit;
}

// 3. CSRF Protection
$token = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
if (!validate_csrf_token($token)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Invalid or expired security token. Please refresh the page and try again.']);
    exit;
}

// 4. Gather and Sanitize Data
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$company = isset($_POST['company']) ? trim($_POST['company']) : '';
$subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

$errors = [];

// 5. Server-Side Validation
if (empty($name)) {
    $errors['name'] = 'Name is required.';
} elseif (strlen($name) < 2 || strlen($name) > 100) {
    $errors['name'] = 'Name must be between 2 and 100 characters.';
}

if (empty($email)) {
    $errors['email'] = 'Email is required.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address.';
}

if (!empty($phone)) {
    // Basic phone validation (allowing digits, spaces, hyphens, and +)
    if (!preg_match('/^[0-9\-\+\s\(\)]+$/', $phone)) {
        $errors['phone'] = 'Please enter a valid phone number.';
    }
}

if (empty($subject)) {
    $errors['subject'] = 'Subject is required.';
} elseif (strlen($subject) < 3 || strlen($subject) > 150) {
    $errors['subject'] = 'Subject must be between 3 and 150 characters.';
}

if (empty($message)) {
    $errors['message'] = 'Message is required.';
} elseif (strlen($message) < 10 || strlen($message) > 5000) {
    $errors['message'] = 'Message must be between 10 and 5000 characters.';
}

// If there are validation errors, return them
if (!empty($errors)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

// Sanitization
$sanitizedData = [
    'name' => htmlspecialchars(strip_tags($name), ENT_QUOTES, 'UTF-8'),
    'email' => filter_var($email, FILTER_SANITIZE_EMAIL),
    'phone' => htmlspecialchars(strip_tags($phone), ENT_QUOTES, 'UTF-8'),
    'company' => htmlspecialchars(strip_tags($company), ENT_QUOTES, 'UTF-8'),
    'subject' => htmlspecialchars(strip_tags($subject), ENT_QUOTES, 'UTF-8'),
    'message' => htmlspecialchars(strip_tags($message), ENT_QUOTES, 'UTF-8')
];

// 6. Send Emails
$adminNotificationSuccess = send_developer_notification($sanitizedData);
$visitorThankyouSuccess = send_visitor_thankyou($sanitizedData);

if ($adminNotificationSuccess) {
    // Reset CSRF token to prevent replay attacks
    unset($_SESSION['csrf_token']);
    
    echo json_encode([
        'success' => true,
        'message' => 'Thank you! Your message has been sent successfully. A confirmation email has been sent to your inbox.'
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Sorry, we encountered a technical issue sending your email. Please try again later or email directly.'
    ]);
}
