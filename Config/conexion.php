<?php
// Centralized Database Connection Configuration

$servername   = getenv('DB_HOST') ?: 'localhost';
$username     = getenv('DB_USER') ?: 'root';
$password     = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$databasename = getenv('DB_NAME') ?: 'agencia';
$port         = getenv('DB_PORT') ? intval(getenv('DB_PORT')) : 3306;

// Create connection to database
$conn = mysqli_connect($servername, $username, $password, $databasename, $port);

if (!$conn) {
    error_log("Database connection failed: " . mysqli_connect_error());
}
