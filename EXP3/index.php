<?php
// PHP CODE: This must be at the very top of the file
// Set the timezone
date_default_timezone_set('Asia/Kolkata'); 

// 1. Get current page name and time
$currentPage = "Home Page";
$currentTime = date("d-M-Y h:i:s A");

// 2. Set Cookies (Name, Value, Expiry, Path)
// We set expiration to 1 hour (3600 seconds)
setcookie("user_last_page", $currentPage, time() + 3600, "/");
setcookie("user_visit_time", $currentTime, time() + 3600, "/");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Tracker - Home</title>
    
    <style>
        /* CSS STYLES */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f9;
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

        h2 { color: #333; }

        .data-box {
            background: #e8f0fe;
            border: 1px solid #b3d7ff;
            color: #1a73e8;
            padding: 15px;
            margin: 15px 0;
            border-radius: 8px;
            font-weight: bold;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            transition: background 0.3s;
        }

        .btn:hover { background-color: #218838; }
        
        .label { font-size: 0.9em; color: #666; font-weight: normal; display: block; margin-bottom: 5px; }
    </style>
</head>
<body>

    <div class="tracker-card">
        <h2>📊 User Activity Tracker</h2>
        <p>You are currently on: <strong>Home Page</strong></p>

        <div class="data-box" id="activity-display">
            Loading activity data...
        </div>

        <a href="page2.php" class="btn">Go to Page 2 &rarr;</a>
    </div>

    <script>
        // JAVASCRIPT CODE

        // Helper function to get a cookie by name
        function getCookie(name) {
            let cookieArr = document.cookie.split(";");
            
            for(let i = 0; i < cookieArr.length; i++) {
                let cookiePair = cookieArr[i].split("=");
                
                // Remove whitespace at the beginning of the cookie name
                if(name == cookiePair[0].trim()) {
                    // Decode the cookie value and return
                    return decodeURIComponent(cookiePair[1]);
                }
            }
            return null; // Return null if not found
        }

        // Logic to display the data
        function displayActivity() {
            let lastPage = getCookie("user_last_page");
            let visitTime = getCookie("user_visit_time");
            let displayDiv = document.getElementById("activity-display");

            if (lastPage && visitTime) {
                // Changing innerHTML dynamically
                displayDiv.innerHTML = `
                    <span class="label">Last Visited / Current:</span>
                    ${lastPage} <br><br>
                    <span class="label">Timestamp:</span>
                    ${visitTime}
                `;
            } else {
                displayDiv.innerHTML = "No activity recorded yet.";
            }
        }

        // Run the function when page loads
        displayActivity();
    </script>

</body>
</html>