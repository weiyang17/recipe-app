<?php
$host = "localhost";
$user = "root";
$pass = "";   // XAMPP default
$dbname = "recipe_app";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>