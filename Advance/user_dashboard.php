<?php
// user_dashboard.php
session_start();

// Check if the user is logged in, if not then redirect to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}

// Include database connection
require_once 'config.php';

// Fetch current user's details from session
$current_username = htmlspecialchars($_SESSION["username"]);
$current_user_role = htmlspecialchars($_SESSION["role"]);

// --- Backend Logic to Fetch Dashboard Data ---

// Placeholder for real data fetches. In a real application, you'd query your database for these.
// Example:
// $total_inmates = 0;
// $sql_inmates = "SELECT COUNT(*) FROM inmates_table";
// if ($result = $mysqli->query($sql_inmates)) {
//     $row = $result->fetch_row();
//     $total_inmates = $row[0];
//     $result->free();
// }

// For now, let's use static numbers or simple random ones to simulate dynamism
$total_inmates = 1250; // Replace with actual DB query result
$staff_on_duty = 180;  // Replace with actual DB query result
$incidents_24h = 5;    // Replace with actual DB query result

// You can also fetch recent activities and announcements from a database here
// For this example, they remain static in the HTML for simplicity,
// but you would loop through database results to populate them.

// Close the database connection
$mysqli->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Crime-Prisoner Counselling System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            display: flex;
            min-height: 100vh;
            background-color: #f0f2f5; /* Light grey background */
        }
        #sidebar {
            width: 250px;
            flex-shrink: 0;
            background-color: #343a40; /* Dark sidebar */
            color: white;
            padding-top: 20px;
            position: sticky;
            top: 0;
            height: 100vh; /* Make sidebar fill viewport height */
            overflow-y: auto; /* Enable scrolling for long content */
        }
        #sidebar .nav-link {
            color: rgba(255, 255, 255, 0.7);
            padding: 10px 20px;
        }
        #sidebar .nav-link:hover, #sidebar .nav-link.active {
            color: white;
            background-color: #0d6efd; /* Primary color on hover/active */
            border-radius: 5px;
        }
        #sidebar .sidebar-heading {
            font-size: 1.2rem;
            padding: 0 20px 20px;
            color: rgba(255, 255, 255, 0.9);
            font-weight: bold;
        }
        #content {
            flex-grow: 1;
            padding: 20px;
            background-color: #f8f9fa; /* Lighter content background */
        }
        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            margin-bottom: 20px;
        }
        .navbar-dashboard {
            background-color: #ffffff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <div id="sidebar" class="d-flex flex-column">
        <h3 class="sidebar-heading">Crime-Prisoner Counselling System</h3>
        <hr class="mx-3 my-2" style="border-color: rgba(255,255,255,0.2);">
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="user_dashboard.php" class="nav-link active" aria-current="page">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="user_inmate_management.php" class="nav-link">
                    <i class="bi bi-people me-2"></i> Inmate Management
                </a>
            </li>
            <li>
                <a href="user_staff_management.php" class="nav-link">
                    <i class="bi bi-person-gear me-2"></i> Staff Management
                </a>
            </li>
            <li>
                <a href="user_schedules_events.php" class="nav-link">
                    <i class="bi bi-calendar-check me-2"></i> Schedules & Events
                </a>
            </li>
            <li>
                <a href="user_reports.php" class="nav-link">
                    <i class="bi bi-file-earmark-bar-graph me-2"></i> Reports
                </a>
            </li>
            <li>
                <a href="user_alerts_notifications.php" class="nav-link">
                    <i class="bi bi-bell me-2"></i> Alerts & Notifications
                </a>
            </li>
            <li>
                <a href="user_settings.php" class="nav-link">
                    <i class="bi bi-gear me-2"></i> Settings
                </a>
            </li>
        </ul>
        <hr class="mx-3 my-2" style="border-color: rgba(255,255,255,0.2);">
        <div class="dropdown mx-3 mb-3">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="https://via.placeholder.com/32x32?text=<?php echo substr($current_username, 0, 1); ?>" alt="user" width="32" height="32" class="rounded-circle me-2">
                <strong><?php echo $current_username; ?></strong>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark text-small shadow">
                <li><a class="dropdown-item" href="user_profile.php">Profile</a></li>
                <li><a class="dropdown-item" href="user_settings.php">Settings</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="logout.php">Sign out</a></li>
            </ul>
        </div>
    </div>

    <div id="content" class="d-flex flex-column">
        <nav class="navbar navbar-expand-lg navbar-dashboard rounded-3">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#dashboardNavbar" aria-controls="dashboardNavbar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="dashboardNavbar">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item me-3">
                            <a class="nav-link" href="user_alerts_notifications.php"><i class="bi bi-envelope me-1"></i> Messages</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="bi bi-question-circle me-1"></i> Help</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container-fluid">
            <h1 class="mb-4">Welcome, <?php echo $current_username; ?>!</h1>
            <p class="mb-4 text-muted">You are logged in as a **<?php echo $current_user_role; ?>**.</p>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card text-white bg-primary">
                        <div class="card-body">
                            <h5 class="card-title"><i class="bi bi-people-fill me-2"></i> Total Inmates</h5>
                            <p class="card-text fs-2 fw-bold"><?php echo number_format($total_inmates); ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card text-white bg-success">
                        <div class="card-body">
                            <h5 class="card-title"><i class="bi bi-person-check-fill me-2"></i> Staff On Duty</h5>
                            <p class="card-text fs-2 fw-bold"><?php echo number_format($staff_on_duty); ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card text-white bg-warning">
                        <div class="card-body">
                            <h5 class="card-title"><i class="bi bi-exclamation-triangle-fill me-2"></i> Incidents (Last 24h)</h5>
                            <p class="card-text fs-2 fw-bold"><?php echo number_format($incidents_24h); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">Recent Activities</h5>
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">Inmate #12345 (John Smith) transferred to Block C. <span class="badge bg-secondary float-end">10 min ago</span></li>
                            <li class="list-group-item">Staff (Jane Doe) started shift in Control Room. <span class="badge bg-secondary float-end">30 min ago</span></li>
                            <li class="list-group-item">Visitor (Mike Johnson) check-in for Inmate #67890. <span class="badge bg-secondary float-end">1 hour ago</span></li>
                            <li class="list-group-item">Medical emergency reported in Cell Block A. <span class="badge bg-danger float-end">2 hours ago</span></li>
                            <li class="list-group-item">Food supplies restocked in Kitchen. <span class="badge bg-success float-end">4 hours ago</span></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">Announcements</h5>
                        </div>
                        <div class="card-body">
                            <p class="card-text">Upcoming training session for new security protocols on July 15th at 9 AM in the main conference room.</p>
                            <p class="card-text">Reminder: Annual facility inspection scheduled for next month. Please ensure all areas are compliant.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>