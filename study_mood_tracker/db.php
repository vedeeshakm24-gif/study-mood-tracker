<?php
$conn = new mysqli("localhost", "root", "", "mood_tracker");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>