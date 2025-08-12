<?php
// DEVELOPMENT: show errors while building
ini_set('display_errors', 1);
error_reporting(E_ALL);

$host   = "localhost";
$user   = "root";
$pass   = "";
$dbname = "crud_db";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("DB connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
