<?php
// signup.php


$title = "Sign Up - MindWell";
require_once __DIR__ . '/../config.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  $confirm_password = $_POST['confirm_password'] ?? '';

  // Basic validation
  if (!$name || !$email || !$password || !$confirm_password) {
    $errors[] = "All fields are required.";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email address.";
  } elseif ($password !== $confirm_password) {
    $errors[] = "Passwords do not match.";
  }

  if (empty($errors)) {
    try {
      $pdo = db();
      $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
      $stmt->execute([$email]);

      if ($stmt->fetch()) {
        $errors[] = "Email is already registered.";
      } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $id = bin2hex(random_bytes(16)); // or use a UUID generator
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $hash]);
        header('Location: ?p=signin&registered=1');
        exit;
      }
    } catch (PDOException $e) {
      error_log("MindWell signup error: " . $e->getMessage());
      $errors[] = "Something went wrong. Please try again later.";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title><?= $title ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="<?= $BASE ?>/assets/auth.css">
</head>
<body>

<div class="auth-container">
  <h1>Create your account</h1>

  <?php if ($errors): ?>
    <div class="alert">
      <ul class="mb-0">
        <?php foreach ($errors as $error): ?>
          <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="POST" id="signupForm">
    <input type="text" name="name" placeholder="Full Name" required value="<?= htmlspecialchars($name ?? '') ?>">
    <input type="email" name="email" placeholder="Email" required value="<?= htmlspecialchars($email ?? '') ?>">
    <input type="password" id="password" name="password" placeholder="Password" required>
    <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
    <small id="passwordHelp" style="color:red; display:none;">Passwords do not match</small>
    <button type="submit">Sign Up</button>
  </form>

  <div class="text-center">
    Already have an account? <a href="<?= $BASE ?>/?p=signin">Log in</a>
  </div>
</div>

<script>
  const form = document.getElementById('signupForm');
  const password = document.getElementById('password');
  const confirmPassword = document.getElementById('confirm_password');
  const passwordHelp = document.getElementById('passwordHelp');

  function checkPasswords() {
    if (password.value && confirmPassword.value && password.value !== confirmPassword.value) {
      passwordHelp.style.display = 'block';
      return false;
    } else {
      passwordHelp.style.display = 'none';
      return true;
    }
  }

  confirmPassword.addEventListener('input', checkPasswords);
  password.addEventListener('input', checkPasswords);

  form.addEventListener('submit', function(e) {
    if (!checkPasswords()) {
      e.preventDefault(); // stop form submit
    }
  });
</script>

</body>
</html>
