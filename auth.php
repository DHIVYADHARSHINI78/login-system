<?php
require 'includes/validation.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}


$users = [
    ["username" => "admin", "email" => "admin@example.com", "password" => "Admin@123", "theme" => "light"],
    ["username" => "user1", "email" => "user1@example.com", "password" => "User1@123", "theme" => "dark"],
    ["username" => "user2", "email" => "user2@example.com", "password" => "User2@123", "theme" => "warm"],
    ["username" => "user3", "email" => "user3@example.com", "password" => "User3@123", "theme" => "light"],
];

$username = trim($_POST['username'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');
$remember = isset($_POST['remember']);


if ($username === '' || $email === '' || $password === '') {
    $_SESSION['error'] = "All fields are required";
    header("Location: login.php");
    exit;
}


$authenticated = false;
$theme = 'light'; 

foreach ($users as $user) {
    if (
        $user['username'] === $username &&
        $user['email'] === $email &&
        $user['password'] === $password
    ) {
        $authenticated = true;
        $theme = $user['theme'];
        break;
    }
}

if ($authenticated) {


    $_SESSION['username'] = $username;
    $_SESSION['email']    = $email;
    $_SESSION['theme']    = $theme;


    if ($remember) {
       
        setcookie("remember_username", $username, time() + 60);
        setcookie("user_theme", $theme, time() + 60);
    } else {
        
        setcookie("remember_username", "", time() - 3600);
   
        setcookie("user_theme", $theme, time() + 60);
    }

    header("Location: dashboard.php");
    exit;

} else {
    $_SESSION['error'] = "Invalid credentials";
    header("Location: login.php");
    exit;
}
