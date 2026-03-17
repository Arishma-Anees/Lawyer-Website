<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Change to your MySQL username
define('DB_PASS', '');           // Change to your MySQL password
define('DB_NAME', 'lawyer_website');
define('SITE_URL', 'http://localhost/Lawyer Website');
define('SITE_NAME', 'LegalPK');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die('<div style="font-family:Arial;padding:30px;text-align:center;color:red;">
        <h2>Database Connection Error</h2>
        <p>' . $conn->connect_error . '</p>
        <p>Please check your database credentials in <code>includes/db.php</code> and make sure MySQL is running.</p>
    </div>');
}

$conn->set_charset("utf8mb4");

// Set Timezone to Pakistan
date_default_timezone_set('Asia/Karachi');
$conn->query("SET time_zone = '+05:00'");

// Session Start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

