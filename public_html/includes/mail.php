<?php
/**
 * PHPMailer SMTP Configuration & Email Sender
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// Include PHPMailer files
require_once __DIR__ . '/PHPMailer/Exception.php';
require_once __DIR__ . '/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/SMTP.php';

/**
 * Configure and return a new PHPMailer instance.
 * 
 * @return PHPMailer
 */
function get_phpmailer_instance() {
    $mail = new PHPMailer(true);

    // Hostinger SMTP configuration settings
    // IMPORTANT: Update these credentials in your live server environment.
    $mail->isSMTP();
    $mail->Host       = 'smtp.hostinger.com';             // Hostinger SMTP Server
    $mail->SMTPAuth   = true;                             // Enable SMTP authentication
    $mail->Username   = 'contact@ganeshshastri.in';    // Your Hostinger SMTP email
    $mail->Password   = 'zivZew-zagjed-bogmi6';   // Your Hostinger SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;      // Enable implicit SSL encryption (port 465)
    $mail->Port       = 465;                              // SMTP Port (465 for SSL, 587 for TLS)
    $mail->CharSet    = 'UTF-8';

    return $mail;
}

/**
 * Sends a notification email to the developer.
 * 
 * @param array $data The sanitized form data
 * @return bool
 */
function send_developer_notification($data) {
    try {
        $mail = get_phpmailer_instance();

        // Recipients
        $mail->setFrom('contact@ganeshshastri.in', 'Portfolio Contact Form');
        $mail->addAddress('ganeshbijapurkar@gmail.com', 'Ganesh Bijapurkar'); // Destination Email
        $mail->addReplyTo($data['email'], $data['name']);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Portfolio Contact: ' . $data['subject'];

        // Clean values for output
        $name = htmlspecialchars($data['name']);
        $email = htmlspecialchars($data['email']);
        $phone = htmlspecialchars($data['phone']);
        $company = htmlspecialchars($data['company']);
        $subject = htmlspecialchars($data['subject']);
        $message = nl2br(htmlspecialchars($data['message']));

        $mail->Body = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 8px; background-color: #f9f9f9;'>
                <h2 style='color: #FF8A3D; border-bottom: 2px solid #FF8A3D; padding-bottom: 10px;'>New Contact Form Submission</h2>
                <table style='width: 100%; border-collapse: collapse; margin-top: 15px;'>
                    <tr style='background-color: #f2f2f2;'>
                        <td style='padding: 10px; font-weight: bold; width: 150px;'>Name:</td>
                        <td style='padding: 10px;'>{$name}</td>
                    </tr>
                    <tr>
                        <td style='padding: 10px; font-weight: bold;'>Email:</td>
                        <td style='padding: 10px;'>{$email}</td>
                    </tr>
                    <tr style='background-color: #f2f2f2;'>
                        <td style='padding: 10px; font-weight: bold;'>Phone:</td>
                        <td style='padding: 10px;'>{$phone}</td>
                    </tr>
                    <tr>
                        <td style='padding: 10px; font-weight: bold;'>Company:</td>
                        <td style='padding: 10px;'>{$company}</td>
                    </tr>
                    <tr style='background-color: #f2f2f2;'>
                        <td style='padding: 10px; font-weight: bold;'>Subject:</td>
                        <td style='padding: 10px;'>{$subject}</td>
                    </tr>
                </table>
                <h3 style='color: #333; margin-top: 25px;'>Message:</h3>
                <div style='background-color: #ffffff; padding: 15px; border-left: 4px solid #FF8A3D; border-radius: 4px; font-style: italic; color: #555;'>
                    {$message}
                </div>
                <div style='margin-top: 25px; font-size: 11px; color: #888; text-align: center;'>
                    Submitted via cinematic developer portfolio.
                </div>
            </div>
        ";

        // Plain-text alternative
        $mail->AltBody = "New contact form submission:\n\n" .
                         "Name: {$data['name']}\n" .
                         "Email: {$data['email']}\n" .
                         "Phone: {$data['phone']}\n" .
                         "Company: {$data['company']}\n" .
                         "Subject: {$data['subject']}\n\n" .
                         "Message:\n{$data['message']}";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Notification mail failed: " . $mail->ErrorInfo);
        return false;
    }
}

/**
 * Sends a thank you auto-response to the visitor.
 * 
 * @param array $data The sanitized form data
 * @return bool
 */
function send_visitor_thankyou($data) {
    try {
        $mail = get_phpmailer_instance();

        // Recipients
        $mail->setFrom('contact@ganeshshastri.in', 'Ganesh Bijapurkar');
        $mail->addAddress($data['email'], $data['name']);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Thank you for reaching out, ' . $data['name'] . '!';

        $name = htmlspecialchars($data['name']);
        
        $mail->Body = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 8px; background-color: #0d0d0d; color: #ffffff;'>
                <div style='text-align: center; margin-bottom: 20px;'>
                    <h1 style='color: #FF8A3D; font-size: 24px; margin: 0;'>GANESH BIJAPURKAR</h1>
                    <p style='color: #5DA9FF; font-size: 14px; margin: 5px 0 0 0;'>Creative Full Stack Developer</p>
                </div>
                <hr style='border: 0; border-top: 1px solid #333; margin: 20px 0;'>
                <p style='font-size: 16px; line-height: 1.5; color: #e0e0e0;'>Hello {$name},</p>
                <p style='font-size: 15px; line-height: 1.6; color: #cccccc;'>
                    Thank you for visiting my developer portfolio and reaching out. I have successfully received your message regarding <strong>\"" . htmlspecialchars($data['subject']) . "\"</strong>.
                </p>
                <p style='font-size: 15px; line-height: 1.6; color: #cccccc;'>
                    I will review your message and get back to you as soon as possible, typically within 24-48 hours. If this is an urgent matter, please feel free to specify that in a follow-up or contact me directly.
                </p>
                <div style='background-color: #1a1a1a; padding: 15px; border-radius: 6px; margin: 25px 0; border: 1px solid #2d2d2d;'>
                    <h4 style='margin: 0 0 10px 0; color: #FF8A3D;'>My Areas of Expertise:</h4>
                    <ul style='margin: 0; padding-left: 20px; color: #b3b3b3; line-height: 1.5;'>
                        <li>Full Stack Web Development (PHP, JS, Modern UI/UX)</li>
                        <li>Three.js & GSAP Interactive Experiences</li>
                        <li>AI & Automation Solutions</li>
                        <li>Database Design & Systems Optimization</li>
                    </ul>
                </div>
                <p style='font-size: 15px; line-height: 1.6; color: #cccccc;'>Best regards,</p>
                <p style='font-size: 16px; font-weight: bold; color: #FF8A3D; margin: 5px 0 0 0;'>Ganesh Bijapurkar</p>
                <p style='font-size: 13px; color: #888; margin: 5px 0 0 0;'>Hyderabad, India | ganeshbijapurkar@gmail.com</p>
                <hr style='border: 0; border-top: 1px solid #333; margin: 20px 0;'>
                <div style='text-align: center; font-size: 11px; color: #555;'>
                    This is an automated response to confirm receipt of your email. Please do not reply directly to this mail.
                </div>
            </div>
        ";

        // Plain text
        $mail->AltBody = "Hello {$data['name']},\n\n" .
                         "Thank you for contacting me. I have successfully received your message and will get back to you within 24-48 hours.\n\n" .
                         "Details received:\n" .
                         "Subject: {$data['subject']}\n\n" .
                         "Best regards,\n" .
                         "Ganesh Bijapurkar\n" .
                         "Creative Full Stack Developer\n" .
                         "ganeshbijapurkar@gmail.com";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Thank you mail failed: " . $mail->ErrorInfo);
        return false;
    }
}
