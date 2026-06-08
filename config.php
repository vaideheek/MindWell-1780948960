<?php
const DBHOST = '127.0.0.1';
const DBPORT = 8889; // MAMP MySQL port
const DBNAME = 'mindwell';
const DBUSER = 'root';
const DBPASS = 'root';

function db() {
    static $pdo;
    if ($pdo) return $pdo;
    $dsn = "mysql:host=" . DBHOST . ";port=" . DBPORT . ";dbname=" . DBNAME . ";charset=utf8mb4";
    $pdo = new PDO($dsn, DBUSER, DBPASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    return $pdo;
}
?>
