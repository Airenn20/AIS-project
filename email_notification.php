<?php
/**
 * Email Notification Helper using PHPMailer
 * Sends notifications to admin when users sign up or log in
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer files
require_once __DIR__ . '/PHPMailer-master/src/Exception.php';
require_once __DIR__ . '/PHPMailer-master/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer-master/src/SMTP.php';

/**
 * Send email notification for user signup
 * 
 * @param string $fullname - User's full name
 * @param string $email - User's email
 * @param string $contact - User's contact number
 * @param string $address - User's address
 * @return bool - True if email sent successfully, false otherwise
 */
function sendSignupNotification($fullname, $email, $contact, $address) {
    $mail = new PHPMailer(false); // Set to false to not throw exceptions

    try {
        // SMTP Configuration for Gmail
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'jpein27@gmail.com';  // Your Gmail address
        $mail->Password   = 'hhmtsmakbkorrqht';   // Your Gmail App Password (no spaces)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->SMTPDebug  = 0;  // Disable debug output

        // Email settings
        $mail->setFrom('jpein27@gmail.com', 'Website Notification');
        $mail->addAddress($email);  // Send to the user who signed up
        $mail->addBCC('jpein27@gmail.com');  // BCC to admin for tracking

        // Email content
        $mail->isHTML(true);
        $mail->Subject = 'Welcome to Our Website - Registration Successful!';
        $mail->Body = "
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; }
                    .container { padding: 20px; background-color: #f5f5f5; }
                    .header { background-color: #4CAF50; color: white; padding: 15px; text-align: center; }
                    .content { background-color: white; padding: 20px; margin-top: 10px; }
                    .field { margin: 10px 0; }
                    .label { font-weight: bold; color: #333; }
                    .value { color: #666; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h2>🎉 Welcome to Our Website!</h2>
                    </div>
                    <div class='content'>
                        <p>Hello <strong>" . htmlspecialchars($fullname) . "</strong>,</p>
                        <p>Thank you for registering! Your account has been successfully created.</p>
                        <h3>Your Registration Details:</h3>
                        <div class='field'>
                            <span class='label'>Full Name:</span>
                            <span class='value'>" . htmlspecialchars($fullname) . "</span>
                        </div>
                        <div class='field'>
                            <span class='label'>Email:</span>
                            <span class='value'>" . htmlspecialchars($email) . "</span>
                        </div>
                        <div class='field'>
                            <span class='label'>Contact:</span>
                            <span class='value'>" . htmlspecialchars($contact) . "</span>
                        </div>
                        <div class='field'>
                            <span class='label'>Address:</span>
                            <span class='value'>" . htmlspecialchars($address) . "</span>
                        </div>
                        <div class='field'>
                            <span class='label'>Registration Date:</span>
                            <span class='value'>" . date('Y-m-d H:i:s') . "</span>
                        </div>
                        <p style='margin-top: 20px;'>You can now log in to your account and start exploring our services.</p>
                        <p>If you didn't create this account, please contact us immediately.</p>
                        <p>Best regards,<br>Website Team</p>
                    </div>
                </div>
            </body>
            </html>
        ";
        $mail->AltBody = "Welcome to iPrint!\n\nHello $fullname,\n\nThank you for registering! Your account has been successfully created.\n\nRegistration Details:\nName: $fullname\nEmail: $email\nContact: $contact\nAddress: $address\nDate: " . date('Y-m-d H:i:s');

        $mail->send();
        return true;
    } catch (Exception $e) {
        // Log error for debugging (optional)
        error_log("Signup notification email failed: " . $mail->ErrorInfo);
        return false;
    }
}

/**
 * Send email notification for user login
 * 
 * @param string $fullname - User's full name
 * @param string $email - User's email
 * @return bool - True if email sent successfully, false otherwise
 */
function sendLoginNotification($fullname, $email) {
    $mail = new PHPMailer(false); // Set to false to not throw exceptions

    try {
        // SMTP Configuration for Gmail
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'jpein27@gmail.com';  // Your Gmail address
        $mail->Password   = 'hhmtsmakbkorrqht';   // Your Gmail App Password (no spaces)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->SMTPDebug  = 0;  // Disable debug output

        // Email settings
        $mail->setFrom('jpein27@gmail.com', 'Website Security');
        $mail->addAddress($email);  // Send to the user who logged in
        $mail->addBCC('jpein27@gmail.com');  // BCC to admin for tracking

        // Get user IP and browser info
        $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';

        // Email content
        $mail->isHTML(true);
        $mail->Subject = 'Login Alert - New Login to Your Account';
        $mail->Body = "
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; }
                    .container { padding: 20px; background-color: #f5f5f5; }
                    .header { background-color: #2196F3; color: white; padding: 15px; text-align: center; }
                    .content { background-color: white; padding: 20px; margin-top: 10px; }
                    .field { margin: 10px 0; }
                    .label { font-weight: bold; color: #333; }
                    .value { color: #666; }
                    .warning { background-color: #fff3cd; padding: 15px; margin-top: 20px; border-left: 4px solid #ffc107; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h2>👤 Login Alert</h2>
                    </div>
                    <div class='content'>
                        <p>Hello <strong>" . htmlspecialchars($fullname) . "</strong>,</p>
                        <p>We detected a new login to your account. Here are the details:</p>
                        <div class='field'>
                            <span class='label'>Login Time:</span>
                            <span class='value'>" . date('Y-m-d H:i:s') . "</span>
                        </div>
                        <div class='field'>
                            <span class='label'>IP Address:</span>
                            <span class='value'>" . htmlspecialchars($ip_address) . "</span>
                        </div>
                        <div class='field'>
                            <span class='label'>Browser/Device:</span>
                            <span class='value'>" . htmlspecialchars($user_agent) . "</span>
                        </div>
                        <div class='warning'>
                            <strong>⚠️ Was this you?</strong><br>
                            If you didn't perform this login, please secure your account immediately by changing your password.
                        </div>
                        <p style='margin-top: 20px;'>Best regards,<br>Website Security Team</p>
                    </div>
                </div>
            </body>
            </html>
        ";
        $mail->AltBody = "Login Alert\n\nHello $fullname,\n\nWe detected a new login to your account.\n\nLogin Details:\nTime: " . date('Y-m-d H:i:s') . "\nIP: $ip_address\nBrowser: $user_agent\n\nIf this wasn't you, please secure your account immediately.";

        $mail->send();
        return true;
    } catch (Exception $e) {
    
        error_log("Login notification email failed: " . $mail->ErrorInfo);
        return false;
    }
}
?>
