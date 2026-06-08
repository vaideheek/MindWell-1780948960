<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$title = "MindWell - Article";
require_once __DIR__ . '/../config.php';
$pdo = db();

// Get slug from URL
$slug = $_GET['slug'] ?? '';
$stmt = $pdo->prepare("
    SELECT a.*, u.full_name AS author
    FROM articles a
    LEFT JOIN users u ON a.author_id = u.user_id
    WHERE a.slug = ?
");
$stmt->execute([$slug]);
$article = $stmt->fetch();

if (!$article) {
    echo "<div class='container py-4'><div class='alert alert-danger'>Article not found.</div></div>";
    exit;
}

$articleJsonLd = [
  "@context" => "https://schema.org",
  "@type" => "Article",
  "headline" => htmlspecialchars($article['title']),
  "alternativeHeadline" => htmlspecialchars($article['summary'] ?? ''),
  "image" => !empty($article['image_url']) ? [$article['image_url']] : [],
  "genre" => htmlspecialchars($article['category'] ?? ''),
  "articleSection" => htmlspecialchars($article['topic'] ?? ''),
  "author" => [
    "@type" => "Person",
    "name" => htmlspecialchars($article['author'] ?? 'MindWell Team')
  ],
  "publisher" => [
    "@type" => "Organization",
    "name" => "MindWell",
    "logo" => [
      "@type" => "ImageObject",
      "url" => $BASE . "/assets/images/preview.png"
    ]
  ],
  "datePublished" => $article['published_at'],
  "dateModified" => $article['updated_at'] ?? $article['published_at'],
  "description" => htmlspecialchars($article['summary'] ?? substr(strip_tags($article['content']), 0, 160)),
  "mainEntityOfPage" => [
    "@type" => "WebPage",
    "@id" => $BASE . "/?p=article&slug=" . urlencode($slug)
  ],
  "url" => $BASE . "/?p=article&slug=" . urlencode($slug),
  "isAccessibleForFree" => true,
  "inLanguage" => "en"
];

$breadcrumbJsonLd = [
  "@context" => "https://schema.org",
  "@type" => "BreadcrumbList",
  "itemListElement" => [
    [
      "@type" => "ListItem",
      "position" => 1,
      "name" => "Home",
      "item" => $BASE . "/"
    ],
    [
      "@type" => "ListItem",
      "position" => 2,
      "name" => "Articles",
      "item" => $BASE . "/?p=articles"
    ],
    [
      "@type" => "ListItem",
      "position" => 3,
      "name" => htmlspecialchars($article['title']),
      "item" => $BASE . "/?p=article&slug=" . urlencode($slug)
    ]
  ]
];

// make both available to header.php
$extra_head = '
<script type="application/ld+json">' .
json_encode([$articleJsonLd, $breadcrumbJsonLd], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
. '</script>';



// --- Handle Save / Unsave logic ---
$userId = $_SESSION['user_id'] ?? null;
$isSaved = false;

if ($userId && isset($article['article_id'])) {
    // Check if already saved
    $check = $pdo->prepare("SELECT 1 FROM saved_articles WHERE user_id = ? AND article_id = ?");
    $check->execute([$userId, $article['article_id']]);
    $isSaved = $check->fetchColumn();

    // If user clicked the save/unsave button
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_save'])) {
        if ($isSaved) {
            $del = $pdo->prepare("DELETE FROM saved_articles WHERE user_id = ? AND article_id = ?");
            $del->execute([$userId, $article['article_id']]);
            $isSaved = false;
        } else {
            $save = $pdo->prepare("INSERT INTO saved_articles (user_id, article_id) VALUES (?, ?)");
            $save->execute([$userId, $article['article_id']]);
            $isSaved = true;
        }
    }
}

// Related articles
$relatedStmt = $pdo->prepare("SELECT slug, title FROM articles WHERE slug != ? ORDER BY created_at DESC LIMIT 2");
$relatedStmt->execute([$slug]);
$relatedArticles = $relatedStmt->fetchAll();

// Prev / Next
$prevStmt = $pdo->prepare("SELECT slug, title FROM articles WHERE created_at < ? ORDER BY created_at DESC LIMIT 1");
$prevStmt->execute([$article['created_at']]);
$prev = $prevStmt->fetch();

$nextStmt = $pdo->prepare("SELECT slug, title FROM articles WHERE created_at > ? ORDER BY created_at ASC LIMIT 1");
$nextStmt->execute([$article['created_at']]);
$next = $nextStmt->fetch();

// Table of contents
$toc = [];
if (!empty($article['content'])) {
    preg_match_all('/<h5[^>]*>(.*?)<\/h5>/', $article['content'], $matches);
    foreach ($matches[1] as $i => $heading) {
        $toc[] = [
            'id' => 'section-' . $i,
            'title' => strip_tags($heading)
        ];
    }
    $article['content'] = preg_replace_callback(
        '/<h5([^>]*)>(.*?)<\/h5>/',
        function ($m) {
            static $i = 0;
            $id = 'section-' . $i++;
            return "<h5 id=\"$id\"{$m[1]}>{$m[2]}</h5>";
        },
        $article['content']
    );
}
?>


<main class="container py-4">
  <!-- Breadcrumb -->
  <nav aria-label="breadcrumb" class="mb-3 small">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= $BASE ?>/">Home</a></li>
      <li class="breadcrumb-item"><a href="<?= $BASE ?>/?p=articles">Articles</a></li>
      <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($article['title']) ?></li>
    </ol>
  </nav>

  <!-- Title -->
  <h1 class="fw-bold"><?= htmlspecialchars($article['title']) ?></h1>

  <!-- Author info -->
  <div class="d-flex align-items-center small text-muted mb-3">
    <div class="rounded-circle bg-brand text-white d-flex align-items-center justify-content-center me-2"
         style="width:28px; height:28px; font-size:0.8rem;">
      <?= strtoupper(substr($article['author'], 0, 2)) ?>
    </div>
    <?= htmlspecialchars($article['author']) ?> · <?= date('M Y', strtotime($article['created_at'])) ?> · <?= htmlspecialchars($article['read_time']) ?> min read
  </div>

  <!-- Save button -->
  <?php if ($userId && isset($article['article_id'])): ?>
    <form method="POST" class="mb-4">
      <input type="hidden" name="toggle_save" value="1">
      <button type="submit"
        class="btn <?= $isSaved ? 'btn-brand' : 'btn-outline-success' ?> btn-sm">
        <?= $isSaved ? 'Saved ✓' : 'Save Article' ?>
      </button>
    </form>
  <?php endif; ?>

  <div class="row">
    <!-- Article Content -->
    <div class="col-lg-9">
      <!-- Hero image -->
      <?php if (!empty($article['image_url'])): ?>
        <div class="mb-4">
          <img src="<?= htmlspecialchars($article['image_url']) ?>"
               alt="<?= htmlspecialchars($article['title']) ?>"
               class="w-100 rounded-3 shadow-sm"
               style="max-height:400px; object-fit:cover;">
        </div>
      <?php endif; ?>

      <!-- Content -->
      <div class="article-content">
        <?= $article['content'] ?>
      </div>

      <!-- Author box -->
      <div class="bg-light rounded-3 p-3 small mb-4 d-flex align-items-center">
        <div class="rounded-circle bg-brand text-white d-flex align-items-center justify-content-center me-2"
             style="width:36px; height:36px; font-size:0.9rem;">
          <?= strtoupper(substr($article['author'], 0, 2)) ?>
        </div>
        <div>
          <div class="fw-semibold"><?= htmlspecialchars($article['author']) ?></div>
          <div class="text-muted">Editor · Evidence reviewer</div>
        </div>
      </div>

      <!-- Prev / Next -->
      <div class="d-flex justify-content-between border-top pt-3">
        <?php if ($prev): ?>
          <a href="<?= $BASE ?>/?p=article&slug=<?= urlencode($prev['slug']) ?>"
             class="small text-decoration-none text-muted">← <?= htmlspecialchars($prev['title']) ?></a>
        <?php endif; ?>
        <?php if ($next): ?>
          <a href="<?= $BASE ?>/?p=article&slug=<?= urlencode($next['slug']) ?>"
             class="small text-decoration-none text-muted ms-auto"><?= htmlspecialchars($next['title']) ?> →</a>
        <?php endif; ?>
      </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-3">
      <div class="position-sticky" style="top: 6rem;">
        <!-- TOC -->
        <?php if (!empty($toc)): ?>
        <div class="bg-white shadow-sm rounded-3 p-3 mb-4">
          <h6 class="fw-semibold">On this page</h6>
          <ol class="list-unstyled small lh-lg">
            <?php foreach ($toc as $t): ?>
              <li><a href="#<?= $t['id'] ?>" class="text-decoration-none text-reset"><?= htmlspecialchars($t['title']) ?></a></li>
            <?php endforeach; ?>
          </ol>
        </div>
        <?php endif; ?>

        <!-- Related -->
        <div class="bg-white shadow-sm rounded-3 p-3 mb-4">
          <h6 class="fw-semibold mb-3">Related</h6>
          <?php foreach ($relatedArticles as $r): ?>
            <a href="<?= $BASE ?>/?p=article&slug=<?= urlencode($r['slug']) ?>" class="text-decoration-none text-reset">
              <div class="bg-light rounded-2 p-2 mb-2 small border">
                <?= htmlspecialchars($r['title']) ?>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Newsletter CTA -->
  <div class="bg-white shadow-sm p-4 rounded-3 my-5">
    <h6 class="fw-semibold mb-2">Get weekly tips</h6>
    <p class="small text-muted">Short, kind, evidence-informed ideas - right to your inbox.</p>
    <form class="d-flex" style="max-width:400px;">
      <input type="email" class="form-control me-2" placeholder="Email address">
      <button class="btn btn-brand">Subscribe</button>
    </form>
  </div>
</main>

