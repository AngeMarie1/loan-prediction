<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "loan_predection"; // CHANGE if needed

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}
?>
