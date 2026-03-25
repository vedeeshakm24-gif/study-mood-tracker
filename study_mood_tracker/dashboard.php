<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<!-- MENU -->
<div class="menu">
    <span onclick="toggleMenu()">⋮</span>
    <div id="dropdown" class="dropdown">
        <a href="history.php">📜 History</a>
        <a href="graph.php">📊 Weekly Graph</a>
        <a href="#" onclick="toggleTheme()">🌙 Toggle Theme</a>
    </div>
</div>

<h1 class="title">🧠 How are you feeling today?</h1>

<form onsubmit="return showSuggestion()" class="mood-container">

    <button type="button" onclick="selectMood('Focused')">🎯 Focused</button>
    <button type="button" onclick="selectMood('Tired')">😴 Tired</button>
    <button type="button" onclick="selectMood('Lazy')">🐢 Lazy</button>
    <button type="button" onclick="selectMood('Optimistic')">🌟 Optimistic</button>
    <button type="button" onclick="selectMood('Overwhelmed')">😵 Overwhelmed</button>

    <br><br>

    <input type="text" id="chapter" placeholder="Enter Chapter" required>

    <br><br>

    <button type="submit">Get Suggestion</button>

</form>
<div id="result" class="result-box"></div>

<br>

<button id="nextBtn" onclick="goNext()" style="display:none;">
➡ Continue
</button>

<script>
let selectedMood = "";

function selectMood(mood) {
    selectedMood = mood;
}

function showSuggestion() {
    let chapter = document.getElementById("chapter").value;
    let msg = "";
    let time = "";
    let breakTime = "";

    if (!selectedMood) {
        alert("Select mood");
        return false;
    }

    if (selectedMood == "Focused") {
        time = "2 hours";
        breakTime = "15 mins";
    }
    else if (selectedMood == "Tired") {
        time = "30 mins";
        breakTime = "10 mins";
    }
    else if (selectedMood == "Lazy") {
        time = "15 mins";
        breakTime = "5 mins";
    }
    else if (selectedMood == "Optimistic") {
        time = "1.5 hours";
        breakTime = "15 mins";
    }
    else {
        time = "20 mins";
        breakTime = "5 mins";
    }

    msg = "📚 Study " + chapter + " for " + time + 
          " and take a break of " + breakTime;

    document.getElementById("result").innerText = msg;

    // store for next page
    localStorage.setItem("studyTime", time);
    localStorage.setItem("breakTime", breakTime);
    localStorage.setItem("chapter", chapter);

    // show next button
    document.getElementById("nextBtn").style.display = "inline-block";

    return false;
}

function goNext() {
    window.location.href = "completion.php";
}

function toggleMenu() {
    let x = document.getElementById("dropdown");
    x.style.display = x.style.display === "block" ? "none" : "block";
}

function toggleTheme() {
    document.body.classList.toggle("dark");
}
</script>

</body>
</html>