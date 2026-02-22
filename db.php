<?php
$conn = new mysqli("localhost", "root", "", "kidsquiz","3307");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>