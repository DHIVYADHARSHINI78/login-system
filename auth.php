<?php
session_start();
require 'includes/validation.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

$username = trim($_POST['username'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');
$remember = isset($_POST['remember']);


$missing = [];

if ($username === '') $missing[] = "Username";
if ($email === '')    $missing[] = "Email";
if ($password === '') $missing[] = "Password";

if (!empty($missing)) {
    $_SESSION['error'] = implode(", ", $missing) . " is required";
    header("Location: login.php");
    exit;
}


if (!validateUsername($username) || !validateEmail($email) || !validatePassword($password)) {
    $_SESSION['error'] = "Invalid username, password, email";
    header("Location: login.php");
    exit;
}


$users = [
    ["username" => "admin", "email" => "admin@example.com", "password" => "Admin@123", "theme" => "light"],
    ["username" => "user1", "email" => "user1@example.com", "password" => "User1@123", "theme" => "dark"],
    ["username" => "user2", "email" => "user2@example.com", "password" => "User2@123", "theme" => "warm"],
    ["username" => "user3", "email" => "user3@example.com", "password" => "User3@123", "theme" => "light"],
];


$userFound = false;
$emailMatch = false;
$passwordMatch = false;
$userTheme = "light";

foreach ($users as $user) {

  
    if ($user['username'] === $username) {
        $userFound = true;

   
        if ($user['email'] === $email) {
            $emailMatch = true;

            if ($user['password'] === $password) {
                $passwordMatch = true;
                $userTheme = $user['theme'];
            }
        }

        break; 
    }
}


if (!$userFound) {
    $_SESSION['error'] = "Invalid username";
    header("Location: login.php");
    exit;
}

if (!$emailMatch) {
    $_SESSION['error'] = "Invalid email";
    header("Location: login.php");
    exit;
}

if (!$passwordMatch) {
    $_SESSION['error'] = "Invalid password";
    header("Location: login.php");
    exit;
}



$_SESSION['username'] = $username;
$_SESSION['email']    = $email;
$_SESSION['theme']    = $userTheme;


if ($remember) {
    setcookie("remember_username", $username, time() + 60);
    setcookie("user_theme", $userTheme, time() + 60);
} else {
    setcookie("remember_username", "", time() - 3600);
    setcookie("user_theme", $userTheme, time() + 60);
}

header("Location: dashboard.php");
exit;
