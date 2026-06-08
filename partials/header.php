<?php
if (!isset($BASE)) {
  $BASE = rtrim(dirname($_SERVER['PHP_SELF']), '/');
}
$title = $title ?? 'MindWell';
$current = $_GET['p'] ?? 'home';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= htmlspecialchars($title) ?></title>
  <meta name="description" content="Calm, evidence-informed mental health guidance and resources for your well-being." />
  <meta name="robots" content="index, follow" />
  <meta name="keywords" content="mental health, wellness, mindfulness, stress relief, emotional wellbeing" />
  <meta name="publisher" content="MindWell Project Team" />
  <meta name="author" content="Vaidehee Kore" />
  <meta name="canonical" content="https://mindwell.com/" />
  <link rel="canonical" href="https://mindwell.com/" />

  <meta property="og:title" content="<?= htmlspecialchars($title ?? 'MindWell - Your mental well-being, simplified.') ?>">
  <meta property="og:description" content="Accessible, evidence-informed guidance for everyday mental health." />
  <meta property="og:image" content="<?= $BASE ?>/assets/images/preview.png" />
  <meta property="og:url" content="https://mindwell.com/" />
  <meta property="og:type" content="website" />

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Inter font -->
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">

  <!-- Global CSS -->
  <link rel="stylesheet" href="<?= $BASE ?>/assets/css/custom.css">
  <?php if (isset($extra_head)) echo $extra_head; ?>
</head>
<body>
<a class="visually-hidden-focusable position-absolute top-0 start-0 m-2 p-2 bg-white rounded" href="#main">Skip to content</a>

<header class="site-header">
  <nav class="navbar navbar-expand-lg bg-white bg-opacity-95 border rounded-3 shadow-sm">
    <div class="container">
      <!-- Brand -->
      <a class="navbar-brand fw-bold fs-4 text-dark" href="<?= $BASE ?>">
        <span style="color: var(--brand);">MindWell</span>
      </a>

      <!-- Toggler -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Collapsible Menu -->
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link <?= ($current ?? '') === 'articles' ? 'active' : '' ?>" href="<?= $BASE ?>/?p=articles">Articles</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= ($current ?? '') === 'resources' ? 'active' : '' ?>" href="<?= $BASE ?>/?p=resources">Resources</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= ($current ?? '') === 'faq' ? 'active' : '' ?>" href="<?= $BASE ?>/?p=faq">FAQ</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= ($current ?? '') === 'about' ? 'active' : '' ?>" href="<?= $BASE ?>/?p=about">About</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= ($current ?? '') === 'contact' ? 'active' : '' ?>" href="<?= $BASE ?>/?p=contact">Contact</a>
          </li>

          <?php if (!empty($_SESSION['user_id'])): ?>
            <li class="nav-item">
              <a class="nav-link <?= in_array(($current ?? ''), ['dashboard','dashboard-dark'], true) ? 'active' : '' ?>" href="<?= $BASE ?>/?p=dashboard">Dashboard</a>
            </li>
            <li class="nav-item">
              <a class="nav-link btn btn-sm ms-lg-2" href="<?= $BASE ?>/?p=logout">Logout</a>
            </li>
          <?php else: ?>
            <li class="nav-item">
              <a class="nav-link <?= ($current ?? '') === 'signin' ? 'active' : '' ?>" href="<?= $BASE ?>/?p=signin">Sign In</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= ($current ?? '') === 'signup' ? 'active' : '' ?>" href="<?= $BASE ?>/?p=signup">Sign Up</a>
            </li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>
</header>


<main id="main" class="container my-4">
