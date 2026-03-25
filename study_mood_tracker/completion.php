<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Task Completion</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h1 class="title">✅ Task Completion</h1>

<div class="center-page">
    <div class="card">

        <p><strong>Chapter:</strong> <span id="chapter"></span></p>
        <p><strong>Study Time:</strong> <span id="time"></span></p>
        <p><strong>Break:</strong> <span id="break"></span></p>

        <br>

        <h3>Did you complete your task?</h3>
        <button onclick="done()">✔ Yes</button>
        <button onclick="notDone()">❌ No</button>

        <br><br>

        <h3>Did you take your break?</h3>
        <button onclick="breakYes()">☕ Yes</button>
        <button onclick="breakNo()">❌ No</button>

        <br><br>

        <p id="status" style="font-weight:bold;"></p>

    </div>
</div>

<script>
// LOAD DATA FROM DASHBOARD
document.getElementById("chapter").innerText = localStorage.getItem("chapter");
document.getElementById("time").innerText = localStorage.getItem("studyTime");
document.getElementById("break").innerText = localStorage.getItem("breakTime");

// TASK STATUS
function done() {
    document.getElementById("status").innerText = "🎉 Great job! Task completed.";
}

function notDone() {
    document.getElementById("status").innerText = "⚠ Try again later. Stay consistent!";
}

// BREAK STATUS
function breakYes() {
    document.getElementById("status").innerText = "☕ Good! You took your break.";
}

function breakNo() {
    document.getElementById("status").innerText = "⚠ Take breaks for better focus!";
}
</script>

</body>
</html>