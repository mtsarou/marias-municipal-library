<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "municipal_library";

// Create database connection
$conn = new mysqli($host, $username, $password, $database);

// Check database connection
if ($conn->connect_error) {
    die("Database connection failed.");
}

// Set character encoding
$conn->set_charset("utf8mb4");