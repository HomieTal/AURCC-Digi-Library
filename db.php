<?php
$host = 'localhost';
$user = 'root';
$pass = ''; 
$dbname = 'aurcc_library_db';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    return $pdo; // ✅ THIS is what was missing
} catch (PDOException $e) {
    die('Connection failed: ' . $e->getMessage());
}
