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

    <div id="sidebar-admin" class="d-flex flex-column">
        <h3 class="sidebar-heading">Counsellor Panel</h3>
        <hr class="mx-4 my-2" style="border-color: rgba(255,255,255,0.2);">
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="counsellor_dashboard.php" class="nav-link active" aria-current="page">
                    <i class="bi bi-person-fill-gear me-3"></i> Dashboard Overview
                </a>
            </li>
            <!--<li>
                <a href="counsellor_assigned_prisoners.php" class="nav-link">
                    <i class="bi bi-people-fill me-3"></i> Counsellor Assigned Prisoners
                </a>
            </li>-->
            
            <li>
                <a href="counsellor_make_counselling.php" class="nav-link">
                    <i class="bi bi-activity me-3"></i> Make Counselling
                </a>
            </li>

            <li>
                <a href="counsellor_view_counsellings.php" class="nav-link">
                    <i class="bi bi-bar-chart-line-fill me-3"></i> View Counsellings
                </a>
            </li>

            <li>
                <a href="counsellor_set_schedule.php" class="nav-link">
                    <i class="bi bi-bar-chart-line-fill me-3"></i> Make Schedule
                </a>
            </li>

            <li>
                <a href="counsellor_attendance.php" class="nav-link">
                    <i class="bi bi-bar-chart-line-fill me-3"></i> Mark Attendance
                </a>
            </li>

            <li>
                <a href="counsellor_notification.php" class="nav-link">
                    <i class="bi bi-exclamation-circle-fill me-3"></i> Counsellor Notifications
                </a>
            </li>
            
            <li>
                <a href="counsellor_report_andfeedback.php" class="nav-link">
                    <i class="bi bi-bar-chart-line-fill me-3"></i> View Reports and Reply
                </a>
            </li>
            <li>
                <a href="counsellor_profile.php" class="nav-link">
                   <i class="bi bi-person-circle me-3"></i>  Profile
                </a>
            </li>
            <li>
                <a href="counsellor_reports.php" class="nav-link">
                   <i class="bi bi-activity me-3"></i> Make Reports
                </a>
            </li>
            <li>
                <hr class="dropdown-divider">
            </li>
            <li>
                <a href="../logout.php" class="nav-link">
                  <i class="bi bi-box-arrow-right me-3"></i>  Logout
                </a>
            </li>
        </ul>
        <hr class="mx-4 my-2" style="border-color: rgba(255,255,255,0.2);">
        <div class="dropdown mx-4 mb-4">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="..\counsellor_image.jpg" alt="admin" width="50" height="50" class="rounded-circle me-2">
                <strong><?php echo htmlspecialchars($counsellor_username); ?></strong>
            </a>
        </div>
    </div>

            
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>