<!DOCTYPE php>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alerts & Notifications - PrisonGuard Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        /* --- USER DASHBOARD COMMON STYLES (Copied from user_dashboard.php) --- */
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
        body {
            display: flex;
            min-height: 100vh;
            background-color: #f0f2f5;
        }
        #sidebar-user {
            width: 280px;
            flex-shrink: 0;
            background-color: #343a40; /* Dark gray for user sidebar */
            color: white;
            padding-top: 20px;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            border-right: 1px solid rgba(0,0,0,0.2);
        }
        #sidebar-user .nav-link {
            color: rgba(255, 255, 255, 0.75);
            padding: 12px 25px;
            display: flex;
            align-items: center;
        }
        #sidebar-user .nav-link:hover, #sidebar-user .nav-link.active {
            color: white;
            background-color: #007bff; /* Bootstrap primary color for user theme */
            border-radius: 0;
        }
        #sidebar-user .sidebar-heading {
            font-size: 1.4rem;
            padding: 0 25px 25px;
            color: white;
            font-weight: bold;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }
        #content-user {
            flex-grow: 1;
            padding: 30px;
            background-color: #ffffff;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,.08);
            margin-bottom: 25px;
        }
        .navbar-user {
            background-color: #ffffff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            border-radius: 8px;
        }
        .card-header-user {
            background-color: #e9ecef;
            border-bottom: 1px solid #dee2e6;
            font-weight: bold;
        }
        /* --- END COMMON STYLES --- */
    </style>
</head>
<body>

       <div id="sidebar" class="d-flex flex-column">
        <h3 class="sidebar-heading">PrisonGuard Pro</h3>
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
                <img src="https://via.placeholder.com/32x32?text=U" alt="mdo" width="32" height="32" class="rounded-circle me-2">
                <strong>John Doe</strong>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark text-small shadow">
                <li><a class="dropdown-item" href="user_profile.php">Profile</a></li>
                <li><a class="dropdown-item" href="index.php">Sign out</a></li> </ul>
        </div>
    </div>

    <div id="content-user" class="d-flex flex-column">
        <nav class="navbar navbar-expand-lg navbar-user rounded-3">
            <div class="container-fluid">
                <span class="navbar-brand text-dark fw-bold">User Dashboard</span>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#userNavbar" aria-controls="userNavbar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="userNavbar">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item me-3">
                            <a class="nav-link" href="user_alerts_notifications.php"><i class="bi bi-bell-fill text-warning me-1"></i> Notifications (<span class="badge bg-danger rounded-pill">5</span>)</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="bi bi-question-circle me-1"></i> Help</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container-fluid">
            <h1 class="mb-4 text-dark">Alerts & Notifications</h1>

            <p class="text-muted mb-4">Stay informed about critical events, system updates, and personal activity within PrisonGuard Pro.</p>

            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header card-header-user">
                            <h5 class="mb-0">Urgent & Critical Alerts</h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-danger d-flex align-items-center mb-2" role="alert">
                                <i class="bi bi-exclamation-triangle-fill flex-shrink-0 me-2" style="font-size: 1.5rem;"></i>
                                <div>
                                    **Emergency**: Inmate INM1002 attempting escape from Isolation Unit B-1. Proceed with caution.
                                    <small class="d-block text-muted">2:30 PM, Today (06/30/2025)</small>
                                </div>
                                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            <div class="alert alert-warning d-flex align-items-center mb-2" role="alert">
                                <i class="bi bi-lightbulb-fill flex-shrink-0 me-2" style="font-size: 1.5rem;"></i>
                                <div>
                                    **Critical System Update**: Database maintenance scheduled for 03:00 AM - 04:00 AM, 07/01/2025. System may be briefly unavailable.
                                    <small class="d-block text-muted">1:45 PM, Today (06/30/2025)</small>
                                </div>
                                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            <div class="text-end mt-3">
                                <button class="btn btn-outline-danger"><i class="bi bi-archive-fill me-2"></i> Archive All Critical</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header card-header-user">
                            <h5 class="mb-0">General Announcements & Updates</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-bold"><i class="bi bi-megaphone-fill me-2 text-info"></i> New Policy: Food Service Regulations Updated</div>
                                        <small class="text-muted">Review the new guidelines in the Documents section. <span class="badge bg-secondary">New</span></small>
                                    </div>
                                    <small>2:00 PM</small>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-bold"><i class="bi bi-info-circle-fill me-2 text-primary"></i> Training Session Reminder: De-escalation Techniques</div>
                                        <small class="text-muted">Tomorrow at 10:00 AM, Training Room 1.</small>
                                    </div>
                                    <small>10:00 AM</small>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-bold"><i class="bi bi-check-circle-fill me-2 text-success"></i> Monthly Security Check Completed Successfully</div>
                                        <small class="text-muted">No major issues reported.</small>
                                    </div>
                                    <small>Yesterday</small>
                                </li>
                            </ul>
                            <div class="text-end mt-3">
                                <button class="btn btn-outline-primary"><i class="bi bi-book-fill me-2"></i> View All Announcements</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header card-header-user">
                    <h5 class="mb-0">My Activity Notifications</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <i class="bi bi-person-check-fill me-2 text-success"></i> Inmate Movement (INM1001) confirmed by Sgt. Adewale.
                                <small class="d-block text-muted">2:35 PM, Today</small>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-secondary"><i class="bi bi-check2"></i> Mark Read</button>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <i class="bi bi-file-earmark-text-fill me-2 text-primary"></i> Your Incident Report #IR-2025-005 has been reviewed.
                                <small class="d-block text-muted">1:00 PM, Today</small>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-secondary"><i class="bi bi-check2"></i> Mark Read</button>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <i class="bi bi-calendar-check-fill me-2 text-info"></i> Shift assignment for 07/05/2025 updated by Dept Head.
                                <small class="d-block text-muted">Yesterday</small>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-secondary"><i class="bi bi-check2"></i> Mark Read</button>
                        </li>
                    </ul>
                    <div class="text-end mt-3">
                        <button class="btn btn-outline-primary"><i class="bi bi-check2-all me-2"></i> Mark All As Read</button>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header card-header-user">
                    <h5 class="mb-0">Notification Settings</h5>
                </div>
                <div class="card-body">
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" id="emailNotifications" checked>
                        <label class="form-check-label" for="emailNotifications">Receive email notifications</label>
                    </div>
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" id="smsNotifications">
                        <label class="form-check-label" for="smsNotifications">Receive SMS notifications</label>
                    </div>
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" id="pushNotifications" checked>
                        <label class="form-check-label" for="pushNotifications">Receive in-app push notifications</label>
                    </div>
                    <button class="btn btn-sm btn-outline-primary mt-3"><i class="bi bi-save me-2"></i> Save Settings</button>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>