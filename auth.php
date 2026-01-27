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
    $_SESSION['error_time'] = time();
    header("Location: login.php");
    exit;
}

if (
    validateUsername($username) !== true ||
    validateEmail($email) !== true ||
    validatePassword($password) !== true
) {
    $_SESSION['error'] = "Invalid username, email or password format";
    $_SESSION['error_time'] = time();
    header("Location: login.php");
    exit;
}

$users = [
    ["username" => "admin", "email" => "admin@example.com", "password" => "Admin@123", "theme" => "light"],
    ["username" => "user1", "email" => "user1@example.com", "password" => "User1@123", "theme" => "dark"],
    ["username" => "user2", "email" => "user2@example.com", "password" => "User2@123", "theme" => "warm"],
    ["username" => "user3", "email" => "user3@example.com", "password" => "User3@123", "theme" => "light"],
];


$passwordUser = null;

foreach ($users as $user) {
    if ($user['password'] === $password) {
        $passwordUser = $user;
        break;
    }
}

if ($passwordUser !== null) {

    if (
        $passwordUser['username'] !== $username &&
        $passwordUser['email'] !== $email
    ) {
        $_SESSION['error'] = "Invalid username and email";
    } elseif ($passwordUser['username'] !== $username) {
        $_SESSION['error'] = "Invalid username";
        
    } elseif ($passwordUser['email'] !== $email) {
        $_SESSION['error'] = "Invalid email";
    } else {
        
        $_SESSION['username'] = $passwordUser['username'];
        $_SESSION['email']    = $passwordUser['email'];
        $_SESSION['theme']    = $passwordUser['theme'];

        if ($remember) {
            setcookie("remember_username", $passwordUser['username'], time() + 60);
            setcookie("user_theme", $passwordUser['theme'], time() + 60);
        }

        header("Location: dashboard.php");
        exit;
    }

} else {
    $_SESSION['error'] = "Invalid password";
}


$_SESSION['error_time'] = time();
header("Location: login.php");
exit;
