<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'];

$result = $conn->query("SELECT * FROM tasks WHERE user_id='$user_id'");

echo "<table>
<tr>
<th>Task</th>
<th>Priority</th>
<th>Deadline</th>
<th>Status</th>
<th>Action</th>
</tr>";

while($row = $result->fetch_assoc()){
    echo "<tr>
    <td>{$row['task']}</td>
    <td>{$row['priority']}</td>
    <td>{$row['deadline']}</td>
    <td>{$row['status']}</td>
    <td>
        <a href='complete_task.php?id={$row['id']}'>✔</a>
        <a href='delete_task.php?id={$row['id']}'>❌</a>
    </td>
    </tr>";
}

echo "</table>";
?>