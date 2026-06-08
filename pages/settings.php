<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?p=signin");
    exit;
}

$title = "Settings - MindWell";
$current = 'settings';

// Fetch user + settings from DB
$pdo = db();
$userId = $_SESSION['user_id'];

// User info
$stmt = $pdo->prepare("SELECT full_name, email FROM users WHERE user_id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

// Settings
$stmt = $pdo->prepare("SELECT * FROM user_settings WHERE user_id = ?");
$stmt->execute([$userId]);
$settings = $stmt->fetch() ?: [
    'weekly_tips' => 0,
    'article_reminders' => 0,
    'show_saved_items' => 1,
    'font_size' => 16,
    'reduce_motion' => 0,
    'high_contrast' => 0
];
?>

<section class="container my-4">
  <h1>Settings</h1>
  <p class="text-muted">Manage profile, notifications, accessibility and privacy</p>

  <?php if (isset($_GET['updated'])): ?>
    <div class="alert alert-success">✅ Settings updated successfully!</div>
  <?php endif; ?>

  <form method="POST" action="?p=settings_save" class="d-flex gap-4">

    <!-- Sidebar -->
    <aside class="settings-nav border-end pe-4">
      <ul class="list-unstyled">
        <li><strong>Profile</strong></li>
        <li>Notifications</li>
        <li>Privacy</li>
        <li>Security</li>
        <li>Accessibility</li>
        <li class="text-danger">Delete account</li>
      </ul>
    </aside>

    <!-- Main Settings -->
    <div class="flex-grow-1">

      <!-- Profile -->
      <div class="card-lite mb-4">
        <h2>Profile</h2>
        <div class="mb-3">
          <label for="full_name" class="form-label">Display name</label>
          <input type="text" id="full_name" name="full_name" 
                 value="<?= htmlspecialchars($user['full_name']) ?>" 
                 class="form-control">
        </div>
        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" id="email" name="email" 
                 value="<?= htmlspecialchars($user['email']) ?>" 
                 class="form-control">
        </div>
      </div>

      <!-- Notifications -->
      <div class="card-lite mb-4">
        <h2>Notifications</h2>
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" id="weekly_tips" name="weekly_tips"
            <?= $settings['weekly_tips'] ? 'checked' : '' ?>>
          <label class="form-check-label" for="weekly_tips">Weekly tips email</label>
        </div>
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" id="article_reminders" name="article_reminders"
            <?= $settings['article_reminders'] ? 'checked' : '' ?>>
          <label class="form-check-label" for="article_reminders">Article reminders</label>
        </div>
      </div>

      <!-- Privacy -->
      <div class="card-lite mb-4">
        <h2>Privacy</h2>
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" id="show_saved_items" name="show_saved_items"
            <?= $settings['show_saved_items'] ? 'checked' : '' ?>>
          <label class="form-check-label" for="show_saved_items">Show my saved items on homepage</label>
        </div>
      </div>

      <!-- Security -->
      <div class="card-lite mb-4">
        <h2>Security</h2>
        <a href="#" class="btn btn-outline-success">Update password</a>
      </div>

      <!-- Accessibility -->
      <div class="card-lite mb-4">
        <h2>Accessibility</h2>
        <div class="mb-3">
          <label for="font_size" class="form-label">Font size</label>
          <input type="range" class="form-range" id="font_size" name="font_size" 
                 min="12" max="24" step="1" value="<?= $settings['font_size'] ?>">
        </div>
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" id="reduce_motion" name="reduce_motion"
            <?= $settings['reduce_motion'] ? 'checked' : '' ?>>
          <label class="form-check-label" for="reduce_motion">Reduce motion</label>
        </div>
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" id="high_contrast" name="high_contrast"
            <?= $settings['high_contrast'] ? 'checked' : '' ?>>
          <label class="form-check-label" for="high_contrast">High contrast mode</label>
        </div>
      </div>

      <!-- Delete account -->
      <div class="card-lite bg-light border-danger">
        <h2 class="text-danger">Delete account</h2>
        <p>This will permanently remove your profile and saved items.</p>
        <button type="submit" name="delete_account" value="1" class="btn btn-danger">
          Delete my account
        </button>
      </div>

      <!-- Save button -->
      <div class="mt-4">
        <button type="submit" class="btn btn-brand">Save Changes</button>
      </div>
    </div>
  </form>
</section>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
