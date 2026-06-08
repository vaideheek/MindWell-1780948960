<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?p=signin");
    exit;
}

// Only process via POST — reject GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ?p=settings");
    exit;
}

$pdo = db();
$userId = $_SESSION['user_id'];

// Handle account deletion
if (isset($_POST['delete_account']) && $_POST['delete_account'] == 1) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = ?");
    $stmt->execute([$userId]);

    session_destroy();
    header("Location: ?p=signup&deleted=1");
    exit;
}

// Collect form data
$full_name       = trim($_POST['full_name'] ?? $_SESSION['user_name']);
$email           = trim($_POST['email'] ?? $_SESSION['email']);
$weekly_tips     = isset($_POST['weekly_tips']) ? 1 : 0;
$article_rem     = isset($_POST['article_reminders']) ? 1 : 0;
$show_saved      = isset($_POST['show_saved_items']) ? 1 : 0;
$font_size       = (int)($_POST['font_size'] ?? 16);
$reduce_motion   = isset($_POST['reduce_motion']) ? 1 : 0;
$high_contrast   = isset($_POST['high_contrast']) ? 1 : 0;
$dark_mode       = isset($_POST['dark_mode']) ? 1 : 0;

try {
    // 1) Update profile info
    $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ? WHERE user_id = ?");
    $stmt->execute([$full_name, $email, $userId]);

    $_SESSION['user_name'] = $full_name;
    $_SESSION['email']     = $email;

    // 2) Insert/update user_settings
    $stmt = $pdo->prepare("SELECT setting_id FROM user_settings WHERE user_id = ?");
    $stmt->execute([$userId]);
    $exists = $stmt->fetch();

    if ($exists) {
        $stmt = $pdo->prepare("UPDATE user_settings 
            SET weekly_tips=?, article_reminders=?, show_saved_items=?, 
                font_size=?, reduce_motion=?, high_contrast=?, dark_mode=? 
            WHERE user_id=?");
        $stmt->execute([$weekly_tips, $article_rem, $show_saved, $font_size, $reduce_motion, $high_contrast, $dark_mode, $userId]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO user_settings 
            (user_id, weekly_tips, article_reminders, show_saved_items, font_size, reduce_motion, high_contrast, dark_mode) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$userId, $weekly_tips, $article_rem, $show_saved, $font_size, $reduce_motion, $high_contrast, $dark_mode]);
    }

    header("Location: ?p=settings&updated=1");
    exit;

} catch (PDOException $e) {
    error_log("MindWell settings_save error: " . $e->getMessage());
    header("Location: ?p=settings&error=1");
    exit;
}
