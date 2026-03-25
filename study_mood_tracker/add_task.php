<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'];
$task = $_POST['task'];
$priority = $_POST['priority'];
$deadline = $_POST['deadline'];

$conn->query("INSERT INTO tasks (user_id, task, priority, status, deadline)
VALUES ('$user_id', '$task', '$priority', 'Pending', '$deadline')");

header("Location: dashboard.php");
?>