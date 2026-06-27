<?php
session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax'
]);

require_once __DIR__ . '/vendor/autoload.php';

$client = new Google\Client();
$client->setClientId('223059363652-g283pdi4hn2or15rn8vo51pm1b69dptd.apps.googleusercontent.com');
$client->setClientSecret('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');
$client->setRedirectUri('http://localhost/p/google-callback.php');
$client->addScope("email");
$client->addScope("profile");

if (isset($_GET['code'])) {

    // Fetch token
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

    // Check token errors
    if (isset($token['error'])) {
        die("Error fetching access token: " . $token['error']);
    }

    $client->setAccessToken($token['access_token']);

    // Fetch Google user info
    $oauth = new Google\Service\Oauth2($client);
    $userInfo = $oauth->userinfo->get();

    // Save to session
    $_SESSION['user_email']   = $userInfo->email;
    $_SESSION['user_name']    = $userInfo->name;
    $_SESSION['user_picture'] = $userInfo->picture;
    $_SESSION['user_id']      = $userInfo->email;

    header("Location: Home.php");
    exit();
}

echo "No authorization code received!";
?>
