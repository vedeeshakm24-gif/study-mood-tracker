<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'];
$mood = $_POST['mood'];
$note = $_POST['note'];
$date = date("Y-m-d");

$conn->query("INSERT INTO moods (user_id, mood, note, date)
VALUES ('$user_id', '$mood', '$note', '$date')");

header("Location: dashboard.php");
?>