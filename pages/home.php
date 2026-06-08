<?php
$title = "MindWell | Calm, Evidence-Based Mental Health Guidance";
$meta_description = "Discover accessible, research-backed resources to improve your mental well-being. Explore topics like mindfulness, stress relief, and better sleep.";
$meta_keywords = "mental health, mindfulness, anxiety, self-care, wellness, sleep, psychology, student stress";
$canonical = "https://localhost/mindwell/?p=home";


require_once __DIR__ . '/../config.php';
$pdo = db();

// Fetch distinct topics (limit 4)
$topics = $pdo->query("SELECT DISTINCT topic FROM articles LIMIT 4")->fetchAll();

// Fetch featured guides (latest 6 articles)
$guides = $pdo->query("
  SELECT slug, title, summary, image_url 
  FROM articles 
  ORDER BY created_at DESC 
  LIMIT 6
")->fetchAll();
?>

<!-- Hero Section -->
<section class="row align-items-center mb-5">
  <div class="col-lg-7">
    <h1 class="fw-bold display-5">Your mental well-being, simplified.</h1>
    <p class="text-muted">Calm, accessible resources grounded in evidence - designed for real life.</p>
    <div class="d-flex gap-2 mt-3">
      <a class="btn btn-lg btn-warning text-white" href="<?= $BASE ?>/?p=resources">Explore resources</a>
      <a class="btn btn-lg btn-outline-success" href="<?= $BASE ?>/?p=articles">Browse articles</a>
    </div>
  </div>
  <div class="col-lg-5 d-flex mt-4 mt-lg-0">
  <img src="https://images.vexels.com/media/users/3/245948/isolated/preview/dde137ed80943bf2dbbce5d3440fdcd5-mental-health-stigma-color-stroke.png" 
       alt="MindWell Hero Banner" 
       class="img-fluid rounded-3 hero-img">
</div>
</section>

<!-- Search Section -->
<section class="mb-4">
  <div class="container">
    <div class="search-bar mx-auto">
      <div class="input-group input-group-lg" style="max-width:600px; margin:auto;">
        <input 
          type="text" 
          class="form-control" 
          placeholder="Search coming soon..." 
          aria-label="Search MindWell content"
          disabled
        >
        <button class="btn btn-brand" type="button" disabled aria-label="Search">
          Search
        </button>
      </div>
    </div>
  </div>
</section>

<!-- Topics -->
<section class="mb-3">
  <h2 class="h4 fw-semibold mb-3">Start with a topic</h2>
  <div class="row g-3">
    <div class="col-6 col-md-3">
      <div class="card-lite">
        <div class="fw-semibold text-success">🌿 Stress Relief</div>
        <div class="small text-muted">Fast techniques</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card-lite">
        <div class="fw-semibold text-warning">🌙 Sleep & Rest</div>
        <div class="small text-muted">Better nights</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card-lite">
        <div class="fw-semibold text-info">✨ Mindfulness</div>
        <div class="small text-muted">Everyday calm</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card-lite">
        <div class="fw-semibold text-danger">❤️ Relationships</div>
        <div class="small text-muted">Kind boundaries</div>
      </div>
    </div>
  </div>
</section>

<!-- Featured Guides -->
<section class="mb-5">
  <h2 class="h5 fw-semibold mb-3">Featured guides</h2>
  <div class="row g-3">
    <?php if ($guides): ?>
      <?php foreach ($guides as $g): ?>
        <div class="col-12 col-md-4">
          <div class="card-lite h-100">
            <?php if (!empty($g['image_url'])): ?>
              <div class="mb-2" style="height:120px; overflow:hidden; border-radius:8px;">
                <img src="<?= htmlspecialchars($g['image_url']) ?>" 
                     alt="<?= htmlspecialchars($g['title']) ?>" 
                     class="w-100 h-100" style="object-fit:cover;">
              </div>
            <?php else: ?>
              <div class="bg-light border rounded-3 mb-2 d-flex align-items-center justify-content-center" 
                   style="height:120px; color:#999;">
                No image
              </div>
            <?php endif; ?>
            <div class="fw-semibold"><?= htmlspecialchars($g['title']) ?></div>
            <div class="small text-muted"><?= htmlspecialchars($g['summary']) ?></div>
            <a href="<?= $BASE ?>/?p=article&slug=<?= urlencode($g['slug']) ?>" class="small text-decoration-none">Read →</a>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="col-12"><div class="text-muted">No guides available.</div></div>
    <?php endif; ?>
  </div>
</section>

<!-- Testimonial -->
<section class="mb-5">
  <div class="card-lite text-center fst-italic">
    “Small, kind steps. That’s what finally worked for me.”<br>
    <span class="small text-muted">- Student, 22</span>
  </div>
</section>

<!-- Subscribe -->
<section class="mb-5">
  <h2 class="h6 fw-semibold">Get weekly tips</h2>
  <p class="text-muted">Short, evidence-informed ideas delivered kindly.</p>
  <form onsubmit="event.preventDefault(); this.querySelector('button').textContent='✓ Coming soon!'; this.querySelector('button').disabled=true;" class="row g-2">
    <div class="col-md-6">
      <input type="email" name="email" class="form-control" placeholder="Email address" required>
    </div>
    <div class="col-md-2">
      <button type="submit" class="btn btn-brand w-100">Subscribe</button>
    </div>
  </form>
</section>

<!-- Note strip -->
<section class="mb-5 small text-muted">
  Peer-reviewed sources · WCAG-aware design · Privacy by default
</section>
