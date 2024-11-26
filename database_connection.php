<?php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'zwa_library'; 

$connection = new mysqli($host, $username, $password, $database);

if ($connection->connect_error) {
die("Connection failed: " . $connection->connect_error);
}
?>