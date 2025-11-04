<?php
// config.php - kredencialet për databazën dhe Google Maps

$db_host = 'sql123.infinityfree.com';          // host-i i databazës nga vPanel
$db_name = 'if0_40335011_patundshmeria';       // emri i databazës
$db_user = 'if0_40335011';                     // username
$db_pass = 'Patundshmeri1';                    // password i saktë

define('GOOGLE_MAPS_API_KEY', 'YOUR_GOOGLE_MAPS_API_KEY_HERE'); // vendos çelësin tuaj

try {
    $pdo = new PDO(
        "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4",
        $db_user,
        $db_pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die('Connection failed: ' . $e->getMessage());
}

// Startimi i sesionit
if (session_status() === PHP_SESSION_NONE) session_start();
?>
