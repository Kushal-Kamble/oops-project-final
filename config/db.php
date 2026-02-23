<?php
// ============================================
// config/db.php - Database Connection
// ============================================

$host     = "localhost";
$user     = "root";
$password = "";
$dbname   = "oops_project_final";  // upar wala SQL run karne ke baad ye naam use karo
$port     = 3309;

$conn = new mysqli($host, $user, $password, $dbname, $port);

if ($conn->connect_error) {
    // AJAX request hai to JSON mein error do
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
        header('Content-Type: application/json');
        die(json_encode(['success' => false, 'message' => 'DB Error: ' . $conn->connect_error]));
    }
    die("<h2 style='color:red'>❌ DB Connection fail: " . $conn->connect_error . "</h2>");
}

$conn->set_charset("utf8mb4");
date_default_timezone_set('Asia/Kolkata');