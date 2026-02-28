<?php

$host = 'localhost';
$dbusername = 'root';
$dbpassword = '';
$dbname = 'ardcom';

$conn = new mysqli($host, $dbusername, $dbpassword);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

?>