<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ecoplan_db');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die('<div style="font-family:sans-serif;padding:20px;background:#fdecea;color:#8b1a1a;border-radius:8px;margin:20px;">
        <strong>Database Connection Failed:</strong> ' . $conn->connect_error . '
        <br><small>Make sure XAMPP MySQL is running and ecoplan_db exists.</small>
    </div>');
}

$conn->set_charset('utf8mb4');
?>