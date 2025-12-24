<?php
// Clever Cloud Remote Database Connection
$host = "bt1qhientthnhhpowmja-mysql.services.clever-cloud.com";
$user = "uj7eteyx78ciaenb";
$pass = "GvOLnQX3pyQ9Wnl6JAvA";
$db = "bt1qhientthnhhpowmja";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>