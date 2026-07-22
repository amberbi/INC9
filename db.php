<?php
$host = "localhost";
$user = "atruong24"; 
$pass = "atruong24"; 
$db   = "atruong24";          
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>