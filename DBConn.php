<?php
// DBConn.php - Establishes connection to the MySQL database
$servername = "localhost";
$username = "root"; 
$password = "";     
$dbname = "clothingstore";
$port = 3308; // <-- This tells WAMP to use MySQL 

// Create MySQLi connection
$conn = new mysqli($servername, $username, $password, "", $port);

// Create database if it doesn't exist
$conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
$conn->select_db($dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>