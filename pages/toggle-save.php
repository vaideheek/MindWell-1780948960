<?php
require_once __DIR__.'/../config.php';
if (session_status()===PHP_SESSION_NONE) session_start();
if (empty($_SESSION['user_id'])) { http_response_code(401); exit('signin'); }

$pdo = db();
$articleId = (int)($_POST['article_id'] ?? 0);
$userId = (int)$_SESSION['user_id'];

$exists = $pdo->prepare("SELECT 1 FROM saved_articles WHERE user_id=? AND article_id=?");
$exists->execute([$userId,$articleId]);
if ($exists->fetch()) {
  $del = $pdo->prepare("DELETE FROM saved_articles WHERE user_id=? AND article_id=?");
  $del->execute([$userId,$articleId]);
  echo 'removed';
} else {
  $ins = $pdo->prepare("INSERT INTO saved_articles (user_id, article_id) VALUES (?,?)");
  $ins->execute([$userId,$articleId]);
  echo 'saved';
}
