<?php
session_start();
$host = 'localhost';
$db   = 'grandvista_events';
$user = 'root';
$pass = '';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("Database connection failed. Please import database.sql in phpMyAdmin and check config.php settings.");
}
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function money($value) { return $value === null || $value === '' ? 'Price on request' : '₹' . number_format((float)$value, 2); }
function setting($key, $default='') { global $pdo; try { $s=$pdo->prepare("SELECT setting_value FROM site_settings WHERE setting_key=?"); $s->execute([$key]); return $s->fetchColumn() ?: $default; } catch(Throwable $t) { return $default; } }
?>
