<?php
$title = "FAQs - MindWell";
require_once __DIR__ . '/../config.php';
?>

<main class="container py-1">
  <!-- Header -->
  <!-- Breadcrumb -->
  <nav aria-label="breadcrumb" class="mb-3 small">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= $BASE ?>/">Home</a></li>
      <li class="breadcrumb-item active" aria-current="page">FAQs</li>
    </ol>
  </nav>

  <div class="text-center mb-5">
    <h1 class="fw-bold display-5">Frequently Asked Questions</h1>
    <p class="lead text-muted">Here are some quick answers to things people often ask us about.</p>
  </div>

  <!-- FAQ Accordion -->
  <div class="accordion" id="faqAccordion">

    <!-- FAQ 1 -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="faq1-heading">
        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true" aria-controls="faq1">
          What is MindWell?
        </button>
      </h2>
      <div id="faq1" class="accordion-collapse collapse show" aria-labelledby="faq1-heading" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          MindWell is a student-centered mental wellness platform created as part of a university research project. It combines evidence-based techniques with calming design to make mental health tools more accessible and approachable.
        </div>
      </div>
    </div>

    <!-- FAQ 2 -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="faq2-heading">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">
          Is my personal data safe here?
        </button>
      </h2>
      <div id="faq2" class="accordion-collapse collapse" aria-labelledby="faq2-heading" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Absolutely. MindWell does not collect unnecessary data. If you subscribe to updates, your email is stored securely and never shared. You can also request to delete your information at any time.
        </div>
      </div>
    </div>

    <!-- FAQ 3 -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="faq3-heading">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">
          Are the mental health techniques backed by science?
        </button>
      </h2>
      <div id="faq3" class="accordion-collapse collapse" aria-labelledby="faq3-heading" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Yes. All the techniques presented (e.g., grounding, breathing, CBT-style self-talk) are based on research from cognitive-behavioral therapy, mindfulness, and behavior change science. Sources are cited when possible.
        </div>
      </div>
    </div>

    <!-- FAQ 4 -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="faq4-heading">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4" aria-expanded="false" aria-controls="faq4">
          Can I use this on my phone?
        </button>
      </h2>
      <div id="faq4" class="accordion-collapse collapse" aria-labelledby="faq4-heading" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Yes! MindWell is fully responsive and works beautifully on mobile, tablet, and desktop. It’s optimized to load quickly and display clearly across all screen sizes.
        </div>
      </div>
    </div>

    <!-- FAQ 5 -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="faq5-heading">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5" aria-expanded="false" aria-controls="faq5">
          Is this a crisis support service?
        </button>
      </h2>
      <div id="faq5" class="accordion-collapse collapse" aria-labelledby="faq5-heading" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          No. MindWell does not provide emergency or clinical support. If you're in crisis, please visit the <a href="<?= $BASE ?>/?p=resources">Resources</a> page for helplines and local mental health services.
        </div>
      </div>
    </div>

    <!-- FAQ 6 -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="faq6-heading">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6" aria-expanded="false" aria-controls="faq6">
          Can I suggest a topic or technique to be added?
        </button>
      </h2>
      <div id="faq6" class="accordion-collapse collapse" aria-labelledby="faq6-heading" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Yes, please! You can send suggestions through the <a href="<?= $BASE ?>/?p=contact">Contact</a> page. We're always looking to include more student-relevant tools.
        </div>
      </div>
    </div>

  </div>
</main>
