<?php
require_once "db.php";

echo "Cool! Connected to the server | Server: " . $conn->server_info;
$conn->close();
?>