<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'];

$result = $conn->query("SELECT * FROM moods WHERE user_id='$user_id'");

while($row = $result->fetch_assoc()){
    echo "<p>{$row['date']} - {$row['mood']} ({$row['note']})</p>";
}
?>