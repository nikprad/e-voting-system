<?php
// Disable error reporting for production
error_reporting(0);
ini_set('display_errors', 0);

$host = 'localhost';
$dbname = 'evote_db';   // Database name - matches phpMyAdmin
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed.");
}
?>