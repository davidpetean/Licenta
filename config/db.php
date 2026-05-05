<?php

$host = "localhost";
$dbname = "car_rental_platform";
$username = "root";
$password = "";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Eroare conexiune: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
