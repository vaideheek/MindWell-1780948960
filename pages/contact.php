<?php
$title = "Contact - MindWell";
require_once __DIR__ . '/../config.php';
?>

<main class="container py-1">
  <!-- Page Header -->
  <!-- Breadcrumb -->
  <nav aria-label="breadcrumb" class="mb-3 small">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= $BASE ?>/">Home</a></li>
      <li class="breadcrumb-item active" aria-current="page">Contact</li>
    </ol>
  </nav>

  <div class="text-center mb-5">
    <h1 class="fw-bold display-5">Get in Touch</h1>
    <p class="lead text-muted">Questions, feedback, or ideas? We'd love to hear from you.</p>
  </div>

  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
      <!-- Contact Form -->
      <div class="bg-white rounded-4 shadow-sm p-4">
        <form onsubmit="event.preventDefault(); this.querySelector('button').textContent='✓ Coming soon — thank you!'; this.querySelector('button').disabled=true;">
          <div class="mb-3">
            <label for="name" class="form-label fw-semibold">Your Name</label>
            <input type="text" class="form-control" id="name" placeholder="Enter your full name">
          </div>

          <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email Address</label>
            <input type="email" class="form-control" id="email" placeholder="you@example.com">
          </div>

          <div class="mb-3">
            <label for="message" class="form-label fw-semibold">Message</label>
            <textarea class="form-control" id="message" rows="5" placeholder="Let us know how we can help..."></textarea>
          </div>

          <div class="d-grid">
            <button type="submit" class="btn btn-brand rounded-pill">Send Message</button>
          </div>
        </form>
      </div>

      <!-- Info Note -->
      <div class="text-muted small mt-4">
        <p>
          🧠 <strong>Please note:</strong> MindWell does not offer clinical services or medical advice. If you need urgent help, visit <a href="<?= $BASE ?>/?p=resources">Resources → Crisis Help</a>.
        </p>
      </div>
    </div>
  </div>
</main>
