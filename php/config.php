<?php
$host = "localhost";
$dbname = "register_login";
$user = "root";
$pass = "";
$port = 3307;  // Important!

$conn = new mysqli($host, $user, $pass, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
