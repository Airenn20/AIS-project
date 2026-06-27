<?php
session_start();
require_once 'vendor/autoload.php';

$client = new Google\Client();
$client->setClientId('223059363652-g283pdi4hn2or15rn8vo51pm1b69dptd.apps.googleusercontent.com');
$client->setClientSecret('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');
$client->setRedirectUri('http://localhost/p/google-callback.php');
$client->addScope("email");
$client->addScope("profile");

$authUrl = $client->createAuthUrl();
header('Location: ' . $authUrl);
exit();
?>
