<?php
session_start();
$xmlFile = "users.xml"; 

// Process form
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form values
    $fullname = trim($_POST['fullname']);
    $email    = trim($_POST['email']);
    $contact  = trim($_POST['contact']);
    $address  = trim($_POST['address']);
    $password = trim($_POST['password']);
    $password2= trim($_POST['confirm_password']);

    // Save input values (for repopulating modal)
    $_SESSION['signup_data'] = [
        'fullname' => $fullname,
        'email' => $email,
        'contact' => $contact,
        'address' => $address,
    ];

    // Validation - Check password match FIRST with strict comparison
    if (empty($fullname) || empty($email) || empty($contact) || empty($address) || empty($password) || empty($password2)) {
        $error = "Please fill in all fields!";
    } 
    // Use strcmp for strict password comparison
    elseif (strcmp($password, $password2) !== 0) {
        $error = "Passwords do not match!";
    } 
    elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters!";
    } elseif (!preg_match('/[A-Z]/', $password)) {
        $error = "Password must contain at least 1 uppercase letter!";
    } elseif (!preg_match('/[a-z]/', $password)) {
        $error = "Password must contain at least 1 lowercase letter!";
    } elseif (!preg_match('/[0-9]/', $password)) {
        $error = "Password must contain at least 1 number!";
    } elseif (!preg_match('/[@$!%*?&]/', $password)) {
        $error = "Password must contain at least 1 special character (@$!%*?&)!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } elseif (!preg_match("/^09[0-9]{9}$/", $contact)) {
        $error = "Invalid contact number! Must be 11 digits starting with 09 (e.g., 09123456789)";
    } elseif (strlen($fullname) < 3) {
        $error = "Full name must be at least 3 characters!";
    } elseif (!preg_match('/^[A-Za-z]+(?: [A-Za-z]+)+$/', $fullname)) {
        $error = "Please enter your full name (at least first and last name)!";
    } elseif (strlen($address) < 10) {
        $error = "Please enter a complete address!";
    } else {

        // Load XML or create new one
        if (file_exists($xmlFile) && filesize($xmlFile) > 0) {
            $xml = simplexml_load_file($xmlFile);
            if ($xml === false) $xml = new SimpleXMLElement('<users></users>');
        } else {
            $xml = new SimpleXMLElement('<users></users>');
        }

        // Check if email exists
        foreach ($xml->user as $user) {
            if ((string)$user->email === $email) {
                $_SESSION['signup_error'] = "Email already registered!";
                header("Location: Home.php?signup=error");
                exit;
            }
        }

        // Check if contact exists
        foreach ($xml->user as $user) {
            if ((string)$user->contact === $contact) {
                $_SESSION['signup_error'] = "Contact number already registered!";
                header("Location: Home.php?signup=error");
                exit;
            }
        }

        // Save new account
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $newUser = $xml->addChild('user');
        $newUser->addChild('fullname', htmlspecialchars($fullname));
        $newUser->addChild('email', htmlspecialchars($email));
        $newUser->addChild('contact', htmlspecialchars($contact));
        $newUser->addChild('address', htmlspecialchars($address));
        $newUser->addChild('password', $passwordHash);
        $newUser->addChild('created_at', date('Y-m-d H:i:s'));

        $xml->asXML($xmlFile);

        $_SESSION['success'] = "Account created successfully!";
        unset($_SESSION['signup_data']);

        header("Location: Home.php?signup=success");
        exit;
    }

    // Any validation error:
    $_SESSION['signup_error'] = $error;
    header("Location: Home.php?signup=error");
    exit;
}
?>