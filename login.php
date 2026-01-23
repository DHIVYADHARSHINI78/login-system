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
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body.dark { background-color: #121212; color: white; }
    body.warm { background-color: #FFDAB9; color: #333; }
    body.light { background-color: #f8f9fa; color: #000; }
  </style>
</head>

<body class="<?= $theme_cookie ?>">
  <div class="container mt-5">
    <div class="row justify-content-center">
      
    
      <div class="col-md-4">

        <div class="card shadow">
          <div class="card-body">

            <h4 class="text-center mb-3">Login</h4>

            <?php if($error): ?>
              <div class="alert alert-danger text-center">
                <?= $error ?>
              </div>
            <?php endif; ?>

            <form action="auth.php" method="POST">

              <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control"
                  value="<?= htmlspecialchars($username_cookie) ?>" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
              </div>

              <div class="mb-3 form-check">
                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                <label class="form-check-label" for="remember">Remember Me</label>
              </div>

              <button type="submit" class="btn btn-primary w-100">
                Login
              </button>

            </form>

          </div>
        </div>

      </div>
    </div>
  </div>
</body>
</html>
