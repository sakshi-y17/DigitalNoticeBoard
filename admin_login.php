<?php
require_once __DIR__ . '/bootstrap.php';

$error_message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!is_admin_configured()) {
        $error_message = "Administrator access has not been configured yet. See config.example.php.";
    } elseif (hash_equals(ADMIN_USERNAME, $username) && password_verify($password, ADMIN_PASSWORD_HASH)) {
        session_regenerate_id(true);
        $_SESSION['loggedin'] = true;
        csrf_token();
        header("Location: admin_dashboard.php");
        exit;
    } else {
        $error_message = "Incorrect username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login - College Digital Notice Board</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Montserrat:wght@600;700&display=swap" rel="stylesheet">
</head>
<body>

  <header class="main-header">
    <img src="logo.png" alt="College Logo" class="logo">
    <h1>College Digital Notice Board - Computer Department</h1>
    <button id="dark-mode-toggle" type="button" title="Toggle dark mode" aria-label="Toggle dark mode"></button>
  </header>

  <main>
    <form class="login-card" action="admin_login.php" method="POST">
      <h2>Admin Login</h2>
      
      <?php if (!empty($error_message)): ?>
          <p class="login-error"><?php echo $error_message; ?></p>
      <?php endif; ?>

      <label for="username">Username:</label>
      <input type="text" id="username" name="username" placeholder="Enter your username" autocomplete="username" required>

      <label for="password">Password:</label>
      <input type="password" id="password" name="password" placeholder="Enter your password" autocomplete="current-password" required>

      <button type="submit" class="btn btn-primary">Login</button>
    </form>
  </main>

  <footer class="main-footer">
    <p>© <?php echo date('Y'); ?> College Digital Notice Board</p>
  </footer>

  <script src="darkmode.js"></script>
</body>
</html>
