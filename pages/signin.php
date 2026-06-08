<?php
$title = "Sign In - MindWell";
require_once __DIR__ . '/../config.php';

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$errors = [];



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  if (!$email || !$password) {
    $errors[] = "Email and password are required.";
  } else {
    $pdo = db();
    $stmt = $pdo->prepare("SELECT user_id, full_name, email, password_hash FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($password, $user['password_hash'])) {
      $errors[] = "Invalid email or password.";
    } else {
      // Store session
      $_SESSION['user_id']   = $user['user_id'];
      $_SESSION['user_name'] = $user['full_name'];
      $_SESSION['email']     = $user['email'];

      header("Location: {$BASE}/?p=dashboard");
      exit;
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($title) ?></title>
  <link rel="stylesheet" href="<?= $BASE ?>/assets/auth.css">
</head>
<body>

<div class="auth-container">
  <h1>Welcome back</h1>

  <?php if ($errors): ?>
    <div class="alert">
      <ul class="mb-0">
        <?php foreach ($errors as $error): ?>
          <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="POST">
    <input type="email" name="email" placeholder="Email" required value="<?= htmlspecialchars($email ?? '') ?>">
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Sign In</button>
  </form>

  <div class="text-center">
    Don’t have an account? <a href="<?= $BASE ?>/?p=signup">Sign up</a>
  </div>
</div>

</body>
</html>
