<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'];

$data = [];

$result = $conn->query("SELECT mood, COUNT(*) as count FROM moods WHERE user_id='$user_id' GROUP BY mood");

while($row = $result->fetch_assoc()){
    $data[$row['mood']] = $row['count'];
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Graph</title>
</head>
<body>

<h1>📊 Weekly Mood Analysis</h1>

<canvas id="myChart" width="400" height="200"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const data = {
    labels: <?php echo json_encode(array_keys($data)); ?>,
    datasets: [{
        label: 'Mood Count',
        data: <?php echo json_encode(array_values($data)); ?>
    }]
};

const config = {
    type: 'bar',
    data: data
};

new Chart(document.getElementById('myChart'), config);
</script>

</body>
</html>