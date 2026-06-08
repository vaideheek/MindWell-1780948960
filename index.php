<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

if (session_status() === PHP_SESSION_NONE) session_start();

$BASE = rtrim(dirname($_SERVER['PHP_SELF']), '/');

// allowed pages
$allowed = [
  'home','articles','article','signup','signin',
  'dashboard','dashboard-dark','resources','faq',
  'about','contact','settings','settings_save'
];

$page = $_GET['p'] ?? 'home';
if (!in_array($page, $allowed, true) && $page !== 'logout') {
    $page = 'home';
}

// Handle logout
if ($page === 'logout') {
    $_SESSION = [];
    session_destroy();
    header("Location: index.php?p=home");
    exit;
}

// Dark dashboard redirect
if ($page === 'dashboard' && !empty($_SESSION['theme']) && $_SESSION['theme'] === 'dark') {
    $page = 'dashboard-dark';
}

// Page groups
$auth_pages = ['signup', 'signin'];
$private_pages = ['dashboard', 'dashboard-dark', 'settings'];

// Redirect unauthenticated users
if (in_array($page, $private_pages, true) && empty($_SESSION['user_id'])) {
    header("Location: index.php?p=signin");
    exit;
}

if (in_array($page, $auth_pages, true)) {
    // Pages without header/footer
    require __DIR__ . "/pages/$page.php";
} elseif ($page === 'dashboard-dark') {
    // Full dark dashboard layout
    require __DIR__ . "/pages/dashboard-dark.php";
} else {
    // ✅ Capture page output first so it can set $extra_head
    ob_start();
    require __DIR__ . "/pages/$page.php";
    $pageContent = ob_get_clean();

    // ✅ Now load header and pass any $extra_head defined by the page
    require __DIR__ . "/partials/header.php";
    echo $pageContent;
    require __DIR__ . "/partials/footer.php";
}
