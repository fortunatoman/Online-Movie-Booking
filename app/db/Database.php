<?php
/**
 * Central DB connection for mysqli-based pages.
 * Uses environment variables so it works inside Docker.
 */

$servername = getenv('DB_HOST') ?: 'localhost';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';
$dbname = getenv('DB_NAME') ?: 'moviebook';
$charset = getenv('DB_CHARSET') ?: 'utf8mb4';

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
  die('Could not Connect My Sql: ' . mysqli_error($conn));
}

mysqli_set_charset($conn, $charset);

