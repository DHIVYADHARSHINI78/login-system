<?php
session_start();

$username_cookie = isset($_COOKIE['remember_username']) ? $_COOKIE['remember_username'] : '';
$theme_cookie = isset($_COOKIE['user_theme']) ? $_COOKIE['user_theme'] : 'light';

$error = isset($_SESSION['error']) ? $_SESSION['error'] : '';
unset($_SESSION['error']);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Login</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: #f0f2f5;
      font-family: "Segoe UI", sans-serif;
    }

    .login-box {
      width: 400px;
      margin: 100px auto;
      background: #ffffff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    h3 {
      text-align: center;
      margin-bottom: 25px;
      font-weight: 600;
      color: #333;
    }

    label {
      font-weight: 500;
    }

    .form-control {
      border-radius: 8px;
      padding: 10px;
    }

    .btn-login {
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      font-weight: 500;
    }

    .form-check-label {
      font-size: 14px;
    }

    .alert {
      font-size: 14px;
      padding: 8px;
    }
  </style>
</head>

<body>

  <div class="login-box">
    <h3>User Login</h3>

    <?php if($error): ?>
      <div class="alert alert-danger text-center">
        <?= $error ?>
      </div>
    <?php endif; ?>

    <form action="auth.php" method="POST">

      <div class="mb-3">
        <label>Username</label>
        <input 
          type="text" 
          name="username" 
          class="form-control"
          value="<?= htmlspecialchars($username_cookie) ?>"
          required
        >
      </div>

      <div class="mb-3">
        <label>Email</label>
        <input 
          type="email" 
          name="email" 
          class="form-control"
          required
        >
      </div>

      <div class="mb-3">
        <label>Password</label>
        <input 
          type="password" 
          name="password" 
          class="form-control"
          required
        >
      </div>

      <div class="mb-3 form-check">
        <input 
          type="checkbox" 
          name="remember" 
          class="form-check-input" 
          id="remember"
        >
        <label class="form-check-label" for="remember">
          Remember Me
        </label>
      </div>

      <button type="submit" class="btn btn-primary btn-login">
        Login
      </button>

    </form>
  </div>

</body>
</html>
