<?php

$server = 'localhost';
$user = 'root';
$pass = '123456';
$db   = 'restaurant_management';

$conn = new mysqli($server, $user, $pass, $db);

if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}

session_start();

?>