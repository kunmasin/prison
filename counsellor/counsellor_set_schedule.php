<?php
session_start();
require_once 'config.php';
// Check if the user is logged in, if not then redirect to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: ../login.php");
    exit;
}

// Fetch current user's details from session
$counsellor_username = htmlspecialchars($_SESSION["username"]);
$current_user_role = htmlspecialchars($_SESSION["role"]);


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $counsellor_fullName = $_SESSION["fullName"] ?? null;

    if (!$counsellor_fullName) {
        // Fallback: retrieve from DB based on username
        $stmt = $mysqli->prepare("SELECT fullName FROM counsellors WHERE username = ?");
        $stmt->bind_param("s", $counsellor_username);
        $stmt->execute();
        $stmt->bind_result($retrievedFullName);
        if ($stmt->fetch()) {
            $counsellor_fullName = $retrievedFullName;
            $_SESSION["fullName"] = $retrievedFullName; // Optional: store for next time
        } else {
            die("Error: Could not retrieve counsellor full name.");
        }
        $stmt->close();
    }
    $prisoner_fullName = $_POST["prisoner_fullName"] ?? null;
    if ($prisoner_fullName === "") {
        $prisoner_fullName = null;
    }
    $date = $_POST["schedule_date"];
    $time = $_POST["schedule_time"];
    $type = $_POST["session_type"];
    $location = $_POST["location"];
    $remarks = $_POST["remarks"];

    $stmt = $mysqli->prepare("INSERT INTO counsellor_schedule 
    (counsellor_fullName, prisoner_fullName, schedule_date, schedule_time, session_type, location, remarks) 
    VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $counsellor_fullName, $prisoner_fullName, $date, $time, $type, $location, $remarks);
    
    if ($stmt->execute()) {
        //echo "Schedule created successfully.";
       // if ($prisoner_fullName === true) {
            $msg = "You have a counselling session on $date at $time, at the $location and $remarks.";
            $note = $mysqli->prepare("INSERT INTO notifications (prisoner_fullName, message) VALUES (?, ?)");
            $note->bind_param("ss", $prisoner_fullName, $msg);
            $note->execute();
        //}
    }

    else {
        echo "Error: " . $stmt->error;
    }
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Counsellor Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            display: flex;
            min-height: 100vh;
            background-color: #e9ecef; /* Slightly darker light grey for admin area */
        }
        #sidebar-admin {
            width: 280px; /* Slightly wider sidebar for admin */
            flex-shrink: 0;
            background-color: #212529; /* Even darker, almost black for admin */
            color: white;
            padding-top: 20px;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            border-right: 1px solid rgba(0,0,0,0.2);
        }
        #sidebar-admin .nav-link {
            color: rgba(255, 255, 255, 0.75);
            padding: 12px 25px;
            display: flex;
            align-items: center;
        }
        #sidebar-admin .nav-link:hover, #sidebar-admin .nav-link.active {
            color: white;
            background-color: #dc3545; /* Bootstrap danger color for admin theme */
            border-radius: 0; /* Keep sharp edges for admin */
        }
        #sidebar-admin .sidebar-heading {
            font-size: 1.4rem; /* Larger heading */
            padding: 0 25px 25px;
            color: white;
            font-weight: bold;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }
        #content-admin {
            flex-grow: 1;
            padding: 30px; /* More padding */
            background-color: #f8f9fa; /* Standard content background */
        }
        .card {
            border: none;
            border-radius: 10px; /* Slightly more rounded cards */
            box-shadow: 0 4px 20px rgba(0,0,0,.08); /* More prominent shadow */
            margin-bottom: 25px;
        }
        .navbar-admin {
            background-color: #ffffff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            border-radius: 8px;
        }
        .card-header-admin {
            background-color: #f0f2f5; /* Light background for card headers */
            border-bottom: 1px solid #dee2e6;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <?php include("counsellor_sidebar.php"); ?>


    <div id="content-admin" class="d-flex flex-column">
        <nav class="navbar navbar-expand-lg navbar-admin rounded-3">
            <div class="container-fluid">
                <span class="navbar-brand text-dark fw-bold">Counsellor Make Schedule</span>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar" aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="adminNavbar">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item me-3">
                            <a class="nav-link" href="#"><i class="bi bi-exclamation-circle-fill text-warning me-1"></i> Critical Alerts (3)</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="bi bi-question-diamond me-1"></i> Admin Help</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container-fluid">
        
            <form action="counsellor_set_schedule.php" method="POST" class="p-3 bg-light border rounded">
    <div class="mb-3">
        <label for="prisoner_fullName" class="form-label">Select Prisoner (Optional)</label>
        <select name="prisoner_fullName" class="form-control">
    <option value="">-- General Session --</option>
    <?php
    /*$result = $mysqli->query("SELECT fullName FROM prisoners ORDER BY fullName ASC");
    while ($row = $result->fetch_assoc()) {
        echo '<option value="' . htmlspecialchars($row['fullName']) . '">' . htmlspecialchars($row['fullName']) . '</option>';
    } */
    ?>
</select>

    </div>
    <div class="mb-3">
        <label for="schedule_date" class="form-label">Date</label>
        <input type="date" name="schedule_date" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="schedule_time" class="form-label">Time</label>
        <input type="time" name="schedule_time" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Session Type</label>
        <select name="session_type" class="form-control">
            <option value="one-on-one">One-on-One</option>
            <option value="group">Group</option>
            <option value="general">General</option>
        </select>
    </div>
    <div class="mb-3">
        <label for="location" class="form-label">Location</label>
        <input type="text" name="location" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="remarks" class="form-label">Remarks</label>
        <textarea name="remarks" class="form-control"></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Set Schedule</button>
</form>

            
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>