<?php
session_start();


if(!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$theme = $_SESSION['theme'];
$username = $_SESSION['username'];
$email = $_SESSION['email'];
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body.dark { background-color: #121212; color: white; }
body.warm { background-color: #FFDAB9; color: #333; }
body.light { background-color: #f8f9fa; color: #000; }
</style>
</head>
<body class="<?= $theme ?>">
<div class="container mt-5">
    <h2>Welcome, <?= htmlspecialchars($username) ?></h2>
    <p>Email: <?= htmlspecialchars($email) ?></p>
    <p>Theme: <?= htmlspecialchars($theme) ?></p>
    <a href="logout.php" class="btn btn-danger">Logout</a>
</div>
</body>
</html>
