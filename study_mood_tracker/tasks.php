<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Task Page</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h1 class="title">📋 Your Tasks</h1>

<div class="card">

<table>
<tr>
<th>Task</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM tasks WHERE user_id='$user_id'");

while($row = $result->fetch_assoc()){
    echo "<tr>
    <td>{$row['task']}</td>
    <td>{$row['status']}</td>
    <td>
        <a href='complete_task.php?id={$row['id']}'>✔</a>
        <a href='delete_task.php?id={$row['id']}'>❌</a>
    </td>
    </tr>";
}
?>

</table>

</div>

</body>
</html>