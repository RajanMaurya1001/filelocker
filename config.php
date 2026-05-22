<?php
// Session start karna zaroori hai login track karne ke liye
session_start();

$host = "localhost";
$user = "root"; // Default XAMPP user
$pass = "";     // Default XAMPP password empty hota hai
$dbname = "filelocker_db";

// Connection create karna
$conn = new mysqli($host, $user, $pass, $dbname);

// Connection check karna
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Global Settings (Inhe hum pure project mein use kar sakte hain)
define('SITE_NAME', 'FileLocker');
define('UPLOAD_DIR', 'uploads/');

// Error reporting (Development ke waqt on rakho)
error_reporting(E_ALL);
ini_set('display_errors', 1);
