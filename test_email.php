<?php
/**
 * Email Test Script
 * Run this to test if PHPMailer is working correctly
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/email_notification.php';

echo "<h2>Testing Email Notification System</h2>";
echo "<p>Attempting to send test signup notification...</p>";

// Test signup notification
$result = sendSignupNotification(
    'Test User',
    'delarajjae@gmail.com',
    '1234567890',
    'Test Address, City'
);

if ($result) {
    echo "<p style='color: green;'><strong>✅ SUCCESS!</strong> Email sent successfully to jpein27@gmail.com</p>";
    echo "<p>Check your inbox at jpein27@gmail.com</p>";
} else {
    echo "<p style='color: red;'><strong>❌ FAILED!</strong> Email could not be sent.</p>";
    echo "<p>Possible issues:</p>";
    echo "<ul>";
    echo "<li>Gmail App Password might be incorrect</li>";
    echo "<li>2-Step Verification might not be enabled on jpein27@gmail.com</li>";
    echo "<li>SMTP settings might be blocked by firewall</li>";
    echo "<li>Check your Apache error logs for details</li>";
    echo "</ul>";
}

echo "<hr>";
echo "<h3>Configuration Details:</h3>";
echo "<pre>";
echo "From Email: jpein27@gmail.com\n";
echo "To Email: jpein27@gmail.com\n";
echo "SMTP Host: smtp.gmail.com\n";
echo "SMTP Port: 587\n";
echo "SMTP Secure: STARTTLS\n";
echo "App Password: " . (strlen('kacy vqdn fnio yxjf') === 19 ? "✅ Correct length" : "❌ Wrong length") . "\n";
echo "</pre>";

echo "<hr>";
echo "<p><a href='Home.php'>← Back to Home</a></p>";
?>
