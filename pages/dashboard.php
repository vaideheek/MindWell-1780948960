<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['user_id'])) {
    header("Location: index.php?p=signin");
    exit;
}

$title = "Dashboard - MindWell";
$current = 'dashboard';
$userName = $_SESSION['user_name'] ?? 'User';
$userEmail = $_SESSION['email'] ?? ' ';
?>

<main class="container py-3">
  <!-- Breadcrumb -->
  <nav aria-label="breadcrumb" class="mb-3 small">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= $BASE ?>/">Home</a></li>
      <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
    </ol>
  </nav>
</main>

<section class="welcome text-center my-1">
  <h1>Hello, <?= htmlspecialchars($userName) ?> 👋</h1>
  <p>Welcome back to your MindWell space.</p>
</section>

<div class="dashboard container">
  <div class="grid row">
    <!-- Left Column -->
    <div class="col-md-8 d-flex flex-column gap-3">

      <div class="card-lite highlight">
        <h2>Continue Reading</h2>
        <p>You were last reading “Managing Stress in Daily Life.”</p>
        <a href="#" class="btn btn-brand">Continue</a>
      </div>

      <div class="card-lite">
        <h2>1-Minute Reset</h2>
        <p>A quick breathing exercise to calm your mind.</p>
        <button class="btn btn-brand">Start Reset</button>
      </div>

      <div class="card-lite">
        <h2>Saved Items</h2>
        <ul>
          <li><a href="#">Article: “Coping with Anxiety”</a></li>
          <li><a href="#">Resource: “Mindfulness Guide”</a></li>
        </ul>
      </div>

      <div class="card-lite">
        <h2>Recommended Reads</h2>
        <ul>
          <li><a href="#">“Sleep and Mental Health”</a></li>
          <li><a href="#">“Digital Detox: Why It Matters”</a></li>
        </ul>
      </div>

      <div class="card-lite">
        <h2>Recently Viewed</h2>
        <ul>
          <li><a href="#">“Time Management Tips”</a></li>
          <li><a href="#">“Nutrition and Well-being”</a></li>
        </ul>
      </div>
    </div>

    <!-- Right Column -->
    <div class="col-md-4 d-flex flex-column gap-3">

      <div class="card-lite mood">
        <h2>Check-in</h2>
        <p>How are you feeling today?</p>
        <div class="d-flex gap-2">
          <button class="btn btn-outline-success">Calm</button>
          <button class="btn btn-outline-success">Okay</button>
          <button class="btn btn-warning">Stressed</button>
        </div>
      </div>

      <div class="card-lite">
        <h2>Streak Count</h2>
        <p>You’ve checked in for <strong>5 days</strong> in a row!</p>
      </div>

      <div class="card-lite trusted">
        <h2>Trusted Resources</h2>
        <ul>
          <li><a href="#">WHO: Mental Health</a></li>
          <li><a href="#">Mindfulness Toolkit</a></li>
          <li><a href="#">Crisis Helpline</a></li>
        </ul>
      </div>

      <div class="card-lite">
        <h2>Account Settings</h2>
        <p><strong>Name:</strong> <?= htmlspecialchars($userName) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($userEmail) ?></p>
        <a href="?p=settings" class="btn btn-outline-success">Edit Profile</a>
      </div>

    </div>
  </div>
</div>



<script async src="https://www.googletagmanager.com/gtag/js?id=UA-MINDWELL-X"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'UA-MINDWELL-X');
</script>
