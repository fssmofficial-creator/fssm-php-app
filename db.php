<?php
$host = "sql213.infinityfree.com";
$user = "if0_40752373";
$pass = "DSAZvImN2yf";
$db   = "if0_40752373_MySQL";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
