<?php
session_start();
$adminPage = defined('LOVPET_ADMIN');
$prefix = $adminPage ? '../' : '';
$error = "";

if (isset($_SESSION['user_id'])) {
  // Already logged in – redirect based on role
  if ($_SESSION['user_type'] === 'admin') {
    header("Location: {$prefix}admin-dashboard.php");
    exit();
  } else {
    header("Location: {$prefix}index.php"); // Buyer or Seller → same homepage
    exit();
  }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $role = $adminPage ? 'admin' : ($_POST['role'] ?? '');
  if (!$adminPage && !in_array($role, ['buyer','seller'], true)) {
    http_response_code(400);
    exit('Please choose Buyer or Seller.');
  }
  $email = $_POST['email'];
  $password = $_POST['password'];

  $adminEmail = getenv('LOVPET_ADMIN_EMAIL') ?: 'admin@gmail.com';
  $adminHash = getenv('LOVPET_ADMIN_HASH') ?: '$2y$12$/lZrHkJl8WdoJzyvVET.BOXC3UBxMVLoaroU4VO5H.KJEiDuJy.8m';
  if ($adminPage && $email === $adminEmail && password_verify($password, $adminHash)) {
    session_regenerate_id(true);
    $_SESSION['flash'] = 'Signed in successfully.';
    $_SESSION['user_id'] = 0;
    $_SESSION['fullname'] = "Admin";
    $_SESSION['user_type'] = "admin";
    header("Location: {$prefix}admin-dashboard.php");
    exit();
  }

  if ($adminPage) {
    $error = 'Check your admin email and password.';
  } else {
  $conn = new mysqli("localhost", "root", "", "lovpet_db");
  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }

  $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND role = ?");
  $stmt->bind_param("ss", $email, $role);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    
    if (password_verify($password, $user['password'])) {
      session_regenerate_id(true);
    $_SESSION['flash'] = 'Signed in successfully.';
    $_SESSION['user_id'] = $user['id'];
      $_SESSION['fullname'] = $user['fullname'];
      $_SESSION['user_type'] = $user['role'];

      header("Location: index.php");
      exit();
    } else {
      $error = "Check your role, email and password.";
    }
  } else {
    $error = "Check your role, email and password.";
  }

  $stmt->close();
  $conn->close();
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <?php if ($adminPage): ?><base href="../"><?php endif ?>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login - LovPet</title>
  
  
  
  <link rel="stylesheet" href="login.css" />
  <script src="lucide.js"></script>
  <link rel="stylesheet" href="lovpet.css">
  <script defer src="lovpet.js"></script>
</head>
<body>
<?php if (isset($_SESSION['flash'])): ?>
<div hidden id="lp-flash"><?= htmlspecialchars($_SESSION['flash']) ?></div>
<?php unset($_SESSION['flash']); endif ?>

  <!-- Fixed Home Icon (top-left, always visible) -->
  <a href="index.php" class="back-home" aria-label="Back to Home">
    <i data-lucide="home"></i>
  </a>

  <main class="login-main">
    <div class="login-card">
      <div class="brand-header">
        <div class="logo-icon">
          <i data-lucide="paw-print"></i>
        </div>
        <h1>LovPet</h1>
      </div>

      <h2><?= $adminPage ? 'Admin sign in' : 'Sign in to your account' ?></h2>
      <p class="tagline">Enter your email and password to continue.</p>

      <?php if (!empty($error)) { ?>
        <div class="alert error">
          <i data-lucide="alert-triangle"></i>
          <span><?php echo htmlspecialchars($error); ?></span>
        </div>
      <?php } ?>

      <form class="login-form" method="POST" action="<?= $adminPage ? 'admin/' : 'login.php' ?>">
        <?php if (!$adminPage): ?>
        <div class="input-group">
          <label>Role</label>
          <div class="select-wrapper">
            <select name="role" required>
              <option value="">Select your role</option>

              <option value="buyer">Buyer</option>
              <option value="seller">Seller</option>
            </select>
            <i data-lucide="chevron-down" class="select-icon"></i>
          </div>
        </div>

        <?php endif ?>
        <div class="input-group">
          <label>Email</label>
          <div class="input-wrapper">
            <i data-lucide="mail" class="input-icon"></i>
            <input type="email" name="email" placeholder="Enter your email" required />
          </div>
        </div>

        <div class="input-group">
          <label>Password</label>
          <div class="input-wrapper password-input">
            <i data-lucide="lock" class="input-icon"></i>
            <input type="password" id="password" name="password" placeholder="Enter your password" required />
            <i data-lucide="eye" id="togglePassword" class="toggle-icon"></i>
          </div>
        </div>

        <button type="submit" class="signin-btn">
          <span>Sign In</span>
          <i data-lucide="log-in"></i>
        </button>
      </form>

      <?php if (!$adminPage): ?><p class="footer-text">
        Don't have an account? <a href="register.php">Create one here</a>
      </p><?php endif ?>
    </div>
  </main>


</body>
</html>
