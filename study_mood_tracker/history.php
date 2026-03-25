<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="style.css">
<title>History</title>
</head>
<body>

<h1>📜 Your History</h1>

<!-- MOOD HISTORY -->
<div class="card">
<h2>📈 Mood History</h2>

<?php
$result = $conn->query("SELECT * FROM moods WHERE user_id='$user_id'");

while($row = $result->fetch_assoc()){
    echo "<p>{$row['date']} - {$row['mood']} ({$row['note']})</p>";
}
?>
</div>

<!-- TASK HISTORY -->
<div class="card">
<h2>📋 Task History</h2>

<?php
$result = $conn->query("SELECT * FROM tasks WHERE user_id='$user_id'");

echo "<table>
<tr>
<th>Task</th>
<th>Priority</th>
<th>Deadline</th>
<th>Status</th>
</tr>";

while($row = $result->fetch_assoc()){
    echo "<tr>
    <td>{$row['task']}</td>
    <td>{$row['priority']}</td>
    <td>{$row['deadline']}</td>
    <td>{$row['status']}</td>
    </tr>";
}

echo "</table>";
?>
</div>

</body>
</html>