<?php
// Quick DB connectivity test — not a public page
require_once __DIR__ . '/../config.php';

try {
    $pdo = db();
    $rows = $pdo->query("SELECT COUNT(*) AS cnt FROM articles")->fetch();
    echo "✅ Connected to MySQL. Found {$rows['cnt']} articles.";
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}