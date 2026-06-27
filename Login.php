<?php
session_start();

$xmlFile = "users.xml"; // Your XML file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = md5($_POST['password']); // Hash password with MD5 for comparison

    if (file_exists($xmlFile)) {
        $xml = simplexml_load_file($xmlFile);
        $found = false;

        foreach ($xml->user as $user) {
            if ((string)$user->username === $username && (string)$user->password === $password) {
                $found = true;
                break;
            }
        }

        if ($found) {
            $_SESSION['username'] = $username;
            $_SESSION['logged_in'] = true;
            header("Location: Home.php");
            exit;
        } else {
            $error = "Invalid username or password";
        }
    } else {
        $error = "Users file not found";
    }
}
?><!--
    //THIS IS INCOMPLETE PLEASE EDIT WITH CAUTION OR ELSE IT WON"T RUN
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
       
        $username = $_POST['username'];
        $password = $_POST['password'];
        if ($result = true) {
            header("Location: Home.php"); 
            exit; 
        } else {
            echo "Authentication failed. Please try again."; 
        }
    }
    ?>
-->
<!-- End of PHP CODE -->  

<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>
    <link rel="stylesheet" type="text/css" href="Login.css">
</head>
<body>
    <div class="container">
        <div class="box form-box">
            <h2>Login</h2>
            <form method="POST">
                <label for="username"><b>Username</b></label>
                <input type="text" placeholder="Enter Username" name="username" required>
                <label for="password"><b>Password</b></label>
                <input type="password" placeholder="Enter Password" name="password" required>
                <input type="submit" class="btn" id="login-btn" name="login_btn" value="Login">
            </form>
            <div class="signup-link">
                <p>Don't have an account? <a href="signup.php">Sign Up</a></p>
            </div>
        </div>
    </div>
</body>
</html>
