<?php
// PHP CODE
date_default_timezone_set('Asia/Kolkata'); 

// Update variables for this specific page
$currentPage = "Page 2 (Settings)";
$currentTime = date("d-M-Y h:i:s A");

// Update the Cookies with new data
setcookie("user_last_page", $currentPage, time() + 3600, "/");
setcookie("user_visit_time", $currentTime, time() + 3600, "/");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Tracker - Page 2</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #e0f7fa; /* Slightly different background color */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .tracker-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            text-align: center;
            width: 350px;
        }
        .data-box {
            background: #fff3e0;
            border: 1px solid #ffe0b2;
            color: #e65100;
            padding: 15px;
            margin: 15px 0;
            border-radius: 8px;
            font-weight: bold;
        }
        .btn {
            display: inline-block; text-decoration: none;
            background-color: #007bff; color: white;
            padding: 10px 20px; border-radius: 5px;
        }
        .label { font-size: 0.9em; color: #666; font-weight: normal; display: block; margin-bottom: 5px; }
    </style>
</head>
<body>

    <div class="tracker-card">
        <h2>⚙️ Page 2</h2>
        <p>You are currently on: <strong>Page 2</strong></p>

        <div class="data-box" id="activity-display">
            Loading activity data...
        </div>

        <a href="index.php" class="btn">&larr; Back to Home</a>
    </div>

    <script>
        // Exact same JS logic to read the cookies
        function getCookie(name) {
            let cookieArr = document.cookie.split(";");
            for(let i = 0; i < cookieArr.length; i++) {
                let cookiePair = cookieArr[i].split("=");
                if(name == cookiePair[0].trim()) {
                    return decodeURIComponent(cookiePair[1]);
                }
            }
            return null;
        }

        let lastPage = getCookie("user_last_page");
        let visitTime = getCookie("user_visit_time");
        let displayDiv = document.getElementById("activity-display");

        if (lastPage && visitTime) {
            displayDiv.innerHTML = `
                <span class="label">Cookie Data Updated:</span>
                ${lastPage} <br><br>
                <span class="label">Time:</span>
                ${visitTime}
            `;
        }
    </script>
</body>
</html>