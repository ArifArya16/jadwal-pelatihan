<?php
date_default_timezone_set('Asia/Jakarta');
$host     = "localhost";
$username = "root"; // default XAMPP username
$password = "";     // default XAMPP password
$database = "jadwal_digitalent";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}