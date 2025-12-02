<?php
$hostname = 'localhost';
$username = 'root';
$password = ''; // XAMPP default has no password
$dbname = 'verdeloans';

$conn = new mysqli($hostname, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
