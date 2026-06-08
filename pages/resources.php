<?php
$title = "Resources - MindWell";
require_once __DIR__ . '/../config.php';
?>

<main class="container py-1">
  <!-- Header -->
  <!-- Breadcrumb -->
  <nav aria-label="breadcrumb" class="mb-3 small">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= $BASE ?>/">Home</a></li>
      <li class="breadcrumb-item active" aria-current="page">Resources</li>
    </ol>
  </nav>

  <div class="mb-5">
    <h1 class="fw-bold display-5">Resources</h1>
    <p class="text-muted lead">A curated hub for urgent help, trusted services, and practical self-help tools.</p>
  </div>

  <div class="row g-5">
    <!-- Left Sidebar -->
    <aside class="col-lg-4">
      <div class="d-flex flex-column gap-4">

        <!-- Urgent Help -->
        <div class="p-3 rounded-3 shadow-sm" style="background: #FFF6F6;">
          <div class="fw-semibold text-danger mb-1">Need urgent help?</div>
          <p class="small mb-2">Call local emergency services or a 24/7 crisis line.</p>
          <a href="#" class="btn btn-sm btn-danger rounded-pill">Crisis lines</a>
        </div>

        <!-- Topics -->
        <div>
          <h6 class="fw-semibold mb-2">Topics</h6>
          <div class="d-flex flex-wrap gap-2">
            <span class="chip">Stress</span>
            <span class="chip">Sleep</span>
            <span class="chip">Mindfulness</span>
            <span class="chip">Focus</span>
            <span class="chip">More</span>
          </div>
        </div>

        <!-- Help Now -->
        <div>
          <h6 class="fw-semibold mb-2">Get help now</h6>
          <ul class="list-unstyled small mb-3">
            <li>• University counselling (book online)</li>
            <li>• Local GP/clinic finder</li>
            <li>• 24/7 listening lines</li>
          </ul>
          <a href="#" class="btn btn-sm btn-outline-secondary rounded-pill">See contacts →</a>
        </div>

        <!-- Region -->
        <div>
          <h6 class="fw-semibold mb-2">Region & language</h6>
          <div class="d-flex gap-2">
            <span class="chip bg-light border">United Kingdom</span>
            <span class="chip bg-light border">English</span>
          </div>
        </div>

        <!-- Urgency Guide -->
        <div>
          <h6 class="fw-semibold mb-2">Is this urgent?</h6>
          <ul class="small list-unstyled">
            <li>• If you feel at risk of harm → <strong>Crisis lines</strong></li>
            <li>• If symptoms disrupt daily life → <strong>Book GP/counsellor</strong></li>
            <li>• Otherwise → Try <strong>Self-help toolkit</strong></li>
          </ul>
        </div>
      </div>
    </aside>

    <!-- Main Content -->
    <section class="col-lg-8">
      <!-- Search -->
      <div class="mb-4">
        <!-- <input type="search" class="form-control" placeholder="Search the directory..."> -->
        <small class="text-muted d-block mt-1">Last reviewed: Oct 2025</small>
      </div>

      <!-- Directory List -->
      <div class="vstack gap-3 mb-5">

        <!-- Item 1 -->
        <div class="border rounded-3 p-3 bg-white d-flex justify-content-between align-items-center flex-wrap gap-3">
          <div>
            <div class="fw-semibold">NHS Every Mind Matters — Anxiety</div>
            <div class="text-muted small">nhs.uk • Guides</div>
          </div>
          <div class="d-flex align-items-center gap-2">
            <span class="badge bg-light text-dark">Trusted</span>
            <span class="badge bg-light text-dark">Free</span>
            <a href="#" class="btn btn-sm btn-brand">Open →</a>
          </div>
        </div>

        <!-- Item 2 -->
        <div class="border rounded-3 p-3 bg-white d-flex justify-content-between align-items-center flex-wrap gap-3">
          <div>
            <div class="fw-semibold">Mind.org.uk — Anxiety and panic attacks</div>
            <div class="text-muted small">mind.org.uk • Guides</div>
          </div>
          <div class="d-flex align-items-center gap-2">
            <span class="badge bg-light text-dark">Trusted</span>
            <span class="badge bg-light text-dark">Free</span>
            <a href="#" class="btn btn-sm btn-brand">Open →</a>
          </div>
        </div>

        <!-- Item 3 -->
        <div class="border rounded-3 p-3 bg-white d-flex justify-content-between align-items-center flex-wrap gap-3">
          <div>
            <div class="fw-semibold">Samaritans — 24/7 chat & phone</div>
            <div class="text-muted small">samaritans.org • Chat/Phone (24/7)</div>
          </div>
          <div class="d-flex align-items-center gap-2">
            <span class="badge bg-light text-dark">Chat</span>
            <span class="badge bg-light text-dark">Free</span>
            <a href="#" class="btn btn-sm btn-brand">Open →</a>
          </div>
        </div>

        <!-- Item 4 -->
        <div class="border rounded-3 p-3 bg-white d-flex justify-content-between align-items-center flex-wrap gap-3">
          <div>
            <div class="fw-semibold">Sleep Foundation — Sleep hygiene</div>
            <div class="text-muted small">sleepfoundation.org • Guide</div>
          </div>
          <div class="d-flex align-items-center gap-2">
            <span class="badge bg-light text-dark">Trusted</span>
            <span class="badge bg-light text-dark">Guide</span>
            <a href="#" class="btn btn-sm btn-brand">Open →</a>
          </div>
        </div>
      </div>

      <!-- Self-help toolkit -->
      <div class="row g-4 mb-5">
        <div class="col-md-6">
          <div class="bg-white p-4 rounded-3 shadow-sm h-100">
            <h6 class="fw-semibold mb-3">Downloadables</h6>
            <ul class="list-unstyled small mb-3">
              <li>• Grounding checklist (PDF)</li>
              <li>• Sleep routine builder (PDF)</li>
              <li>• Study focus planner (PDF)</li>
            </ul>
            <a href="#" class="btn btn-sm btn-outline-secondary rounded-pill">Download</a>
          </div>
        </div>
        <div class="col-md-6">
          <div class="bg-white p-4 rounded-3 shadow-sm h-100">
            <h6 class="fw-semibold mb-3">Audio guides</h6>
            <ul class="list-unstyled small mb-3">
              <li>• 5-minute breathing (MP3)</li>
              <li>• Body scan (MP3)</li>
              <li>• Thought labeling (MP3)</li>
            </ul>
            <a href="#" class="btn btn-sm btn-outline-secondary rounded-pill">Play</a>
          </div>
        </div>
      </div>

      <!-- Navigating support -->
      <div class="row g-4">
        <div class="col-md-6">
          <div class="bg-white p-4 rounded-3 shadow-sm h-100">
            <h6 class="fw-semibold mb-2">What to expect</h6>
            <p class="small text-muted">First counselling session basics: length, confidentiality, next steps.</p>
            <a href="#" class="btn btn-sm btn-outline-secondary rounded-pill">Learn more</a>
          </div>
        </div>
        <div class="col-md-6">
          <div class="bg-white p-4 rounded-3 shadow-sm h-100">
            <h6 class="fw-semibold mb-2">Prepare for appointment</h6>
            <p class="small text-muted">Bring goals, symptoms, meds list, and questions you want to ask.</p>
            <a href="#" class="btn btn-sm btn-outline-secondary rounded-pill">Download list</a>
          </div>
        </div>
      </div>

      <!-- Report Broken Link -->
      <div class="text-center small text-muted mt-4">
        See something out of date? <a href="#" class="text-decoration-none">Report a broken link</a>
      </div>
    </section>
  </div>
</main>
