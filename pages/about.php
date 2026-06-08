<?php
$title = "About - MindWell";
require_once __DIR__ . '/../config.php';
?>

<main class="container py-1">
  <!-- Header -->
  <!-- Breadcrumb -->
  <nav aria-label="breadcrumb" class="mb-3 small">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= $BASE ?>/">Home</a></li>
      <li class="breadcrumb-item active" aria-current="page">About</li>
    </ol>
  </nav>

  <div class="text-center mb-5">
    <h1 class="fw-bold display-5">About MindWell</h1>
    <h1>Articles</h1>
    <p class="lead text-muted">Designed with care, backed by research, and built for students.</p>
  </div>

  <div class="row">
    <!-- Left Column -->
    <div class="col-lg-8">

      <!-- Mission -->
      <section class="mb-5 p-4 bg-white rounded-3 shadow-sm">
        <h2 class="h5 fw-semibold text-brand">🌱 Our Mission</h2>
        <p>
          MindWell is a student-centered platform focused on making mental health tools more accessible, calming, and useful for everyday life.
          Our goal is to reduce stigma, lower cognitive load, and support well-being through simple, inclusive, and evidence-informed design.
        </p>
      </section>

      <!-- About the Project / Thesis -->
      <section class="mb-5 p-4 bg-white rounded-3 shadow-sm">
        <h2 class="h5 fw-semibold text-brand">🎓 A Research-Driven Thesis Project</h2>
        <p>
          MindWell was developed as part of the Master’s thesis by <strong>Vaidehee Umesh Kore</strong>, a Business Informatics student at the University of Debrecen.
          The project explores how digital platforms can improve mental health awareness through:
        </p>
        <ul>
          <li><strong>🧠 Web Usability & Accessibility</strong>: Clear navigation, low cognitive load, WCAG-compliant interfaces</li>
          <li><strong>🎨 Calming Visual Design</strong>: Color psychology, balance, and whitespace</li>
          <li><strong>📈 Digital Marketing</strong>: SEO, AIDA, and the RACE framework to increase reach</li>
          <li><strong>💬 Emotional & Inclusive Design</strong>: Language and layout tailored to comfort and clarity</li>
        </ul>
        <p>
          Tools used include Figma, Bootstrap, MySQL, PHP, and Google Analytics to demonstrate how accessible technologies can bridge digital and emotional needs.
        </p>
      </section>

      <!-- What We Offer -->
      <section class="mb-5 p-4 bg-white rounded-3 shadow-sm">
        <h2 class="h5 fw-semibold text-brand">💡 What You’ll Find on MindWell</h2>
        <ul class="list-unstyled">
          <li>✔️ Short, evidence-based articles on stress, focus, and rest</li>
          <li>✔️ Tools and techniques like breathing, reframing, and grounding</li>
          <li>✔️ Calming, distraction-free UI with soft gradients and minimal structure</li>
          <li>✔️ Fully responsive, fast-loading design for all devices</li>
        </ul>
      </section>

      <!-- Design Approach -->
      <section class="mb-5 p-4 bg-white rounded-3 shadow-sm">
        <h2 class="h6 fw-semibold"><em>How we design</em></h2>
        <p>
          Our platform is built with iterative prototyping, WAVE/Lighthouse audits, and student feedback.
          We aim for consistent patterns, minimal friction, and microcopy that guides without overwhelming.
        </p>
      </section>

      <!-- Accessibility -->
      <section class="mb-5 p-4 bg-white rounded-3 shadow-sm">
        <h2 class="h6 fw-semibold">Accessibility commitments</h2>
        <ul class="mb-0">
          <li>AA contrast targets, logical headings, and alt text</li>
          <li>Keyboard access, reduced motion support, and dark mode example</li>
          <li>"Skip to content" and clear outlines for all interactive elements</li>
        </ul>
      </section>

      <!-- Disclaimer -->
      <section class="mb-5 p-4 bg-light rounded-3 border-start border-4 border-warning-subtle">
        <h6 class="fw-semibold text-warning mb-2"><em>Disclaimer & ethics</em></h6>
        <p class="mb-0 small">
          This site is educational and not a substitute for professional diagnosis or emergency care.
          If you or someone you know is in distress, please visit <a href="<?= $BASE ?>/?p=resources">Resources → Crisis lines</a>.
        </p>
      </section>

      <!-- CTA -->
      <div class="text-center">
        <a href="<?= $BASE ?>/?p=articles" class="btn btn-brand btn-lg rounded-pill px-4">🌼 Start Exploring</a>
      </div>

    </div>

    <!-- Right Column -->
    <div class="col-lg-4">
      <div class="bg-white rounded-3 shadow-sm p-4 mb-4">
        <h6 class="fw-semibold"><em>At a glance</em></h6>
        <ul class="small ps-3 mb-0">
          <li>5 core flows • Accessibility toggles • SEO-ready</li>
          <li>WCAG/Lighthouse/WAVE checks in progress</li>
          <li>Calm design system + responsive layout</li>
          <li>Non-clinical, educational tone</li>
        </ul>
      </div>
      <div class="bg-white rounded-3 shadow-sm p-4">
        <h6 class="fw-semibold"><em>Privacy & data</em></h6>
        <p class="small mb-1">
          We only store what's necessary for accounts and saved content. No user-uploaded media.
        </p>
        <p class="small mb-0">
          We plan to log basic actions (e.g., search, save) to improve the site — no ads, no trackers, no third-party sharing.
        </p>
      </div>
    </div>
  </div>
</main>
