<?php
$title = "MindWell - Articles";
require_once __DIR__ . '/../config.php';

$pdo = db();

// Pagination setup
$perPage = 6;
$pageNum = max(1, intval($_GET['page'] ?? 1));
$offset = ($pageNum - 1) * $perPage;

// Fetch articles with pagination
$stmt = $pdo->prepare("
  SELECT a.slug, a.title, a.summary, a.topic, a.read_time, a.image_url, 
         u.full_name AS author
  FROM articles a
  JOIN users u ON a.author_id = u.user_id
  ORDER BY a.created_at DESC
  LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$articles = $stmt->fetchAll();

// Count total for pagination
$total = $pdo->query("SELECT COUNT(*) FROM articles")->fetchColumn();
$totalPages = ceil($total / $perPage);
?>

<main class="container py-1">
  <!-- Breadcrumb -->
  <nav aria-label="breadcrumb" class="mb-3 small">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= $BASE ?>/">Home</a></li>
      <li class="breadcrumb-item active" aria-current="page">Articles</li>
    </ol>
  </nav>

  <!-- Header row -->
  <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-3">
    <h1 class="fw-bold h3 m-0">Explore articles</h1>
  </div>

  <!-- Search + Filters -->
  <div class="mb-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
  <!-- Search -->
  <input type="search" class="form-control mb-2 mb-md-0" placeholder="Search..." style="max: width 100%;">
  </div> 
  <div class="d-flex flex-wrap justify-content-between w-100" style="margin-bottom: 20px;">
    <!-- Filters -->
    <div class="d-flex flex-wrap gap-2 small text-muted align-items-center" style>
      <span class="fw-semibold">Filters:</span>
      <span class="chip">Topic</span>
      <span class="chip">Level</span>
      <span class="chip">Time</span>
      <span class="chip">Format</span>
    </div>

    <!-- Sort + Layout (push to right) -->
    <div class="d-flex gap-2 ms-auto">
      <select class="form-select form-select-sm" style="min-width:140px;">
        <option>Sort: Newest</option>
        <option>Oldest</option>
      </select>
      <select class="form-select form-select-sm" style="min-width:120px;">
        <option>Layout: Grid</option>
        <option>List</option>
      </select>
    </div>
  </div>
  <div class="row">
    <!-- Article Grid -->
    <div class="col-lg-9">
      <div class="row g-4">
        <?php if ($articles): ?>
          <?php foreach ($articles as $a): ?>
            <div class="col-12 col-md-6 col-lg-4">
              <a href="<?= $BASE ?>/?p=article&slug=<?= urlencode($a['slug']) ?>" class="text-decoration-none text-reset">
              <div class="card-lite h-100">
              <?php if (!empty($a['image_url'])): ?>
                <div class="mb-2" style="height:160px; overflow:hidden; border-radius:8px;">
                  <img src="<?= htmlspecialchars($a['image_url']) ?>" 
                      alt="<?= htmlspecialchars($a['title']) ?>" 
                      class="w-100 h-100" 
                      style="object-fit: cover;">
                </div>
              <?php else: ?>
                <div class="bg-light border rounded-3 mb-2 d-flex align-items-center justify-content-center" 
                    style="height:160px; color:#999;">
                  No image
                </div>
              <?php endif; ?>
                <div class="fw-semibold"><?= htmlspecialchars($a['title']) ?></div>
                <div class="small text-muted"><?= htmlspecialchars($a['summary'] ?? '') ?></div>

                <div class="d-flex align-items-center small text-muted my-2">
                  <div class="rounded-circle bg-brand text-white d-flex align-items-center justify-content-center me-2" style="width:28px; height:28px; font-size:0.8rem;">
                    <?= strtoupper(substr($a['author'] ?? 'A', 0, 2)) ?>
                  </div>
                  <?= htmlspecialchars($a['author'] ?? 'Unknown') ?> · <?= htmlspecialchars($a['read_time'] ?? '5') ?> min
                </div>

                <div class="d-flex flex-wrap gap-1 small mb-2">
                  <span class="chip"><?= htmlspecialchars($a['topic'] ?? 'Mental Health') ?></span>
                  <span class="chip">CBT</span>
                </div>

                <div class="d-flex justify-content-end">
                  <button class="btn btn-sm btn-outline-secondary">★ Save</button>
                </div>
              </div>
              </a>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="col-12">
            <div class="alert alert-info">No articles found. Please add some to the database.</div>
          </div>
        <?php endif; ?>
      </div>

      <!-- Pagination -->
      <?php if ($totalPages > 1): ?>
      <nav class="mt-5 d-flex justify-content-center">
        <ul class="pagination pagination-sm gap-2">
          <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?= $i === $pageNum ? 'active' : '' ?>">
              <a class="page-link rounded-pill <?= $i === $pageNum ? 'text-white bg-brand border-0' : 'text-muted border' ?> px-3"
                 href="<?= $BASE ?>/?p=articles&page=<?= $i ?>">
                <?= $i ?>
              </a>
            </li>
          <?php endfor; ?>
          <?php if ($pageNum < $totalPages): ?>
            <li class="page-item">
              <a class="page-link rounded-pill text-muted border px-3" href="<?= $BASE ?>/?p=articles&page=<?= $pageNum + 1 ?>">Next</a>
            </li>
          <?php endif; ?>
        </ul>
      </nav>
      <?php endif; ?>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-3">
      <div class="bg-white rounded-3 p-3 shadow-sm">
        <div class="mb-4">
          <h6 class="fw-semibold">Popular topics</h6>
          <div class="d-flex flex-wrap gap-2">
            <span class="chip">Stress</span>
            <span class="chip">Sleep</span>
            <span class="chip">Mindfulness</span>
          </div>
        </div>

        <div class="mb-4">
          <h6 class="fw-semibold">Most read</h6>
          <ul class="list-unstyled small">
            <li><a href="#">Box breathing</a></li>
            <li><a href="#">Thought labeling</a></li>
            <li><a href="#">Sleep hygiene</a></li>
          </ul>
        </div>

        <div class="mb-4">
          <h6 class="fw-semibold">Get weekly tips</h6>
          <div class="p-3 rounded-3" style="background:#F0FDF4;">
            <form class="d-flex">
              <input type="email" class="form-control form-control-sm me-2" placeholder="Email">
              <button class="btn btn-sm btn-brand">Subscribe</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
