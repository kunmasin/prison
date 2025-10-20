<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedules & Events - PrisonGuard Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        /* --- USER DASHBOARD COMMON STYLES (Copied from user_dashboard.html) --- */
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
                <li><a class="dropdown-item" href="logout.php">Sign out</a></li> </ul>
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
                            <a class="nav-link" href="#"><i class="bi bi-bell-fill text-warning me-1"></i> Notifications (5)</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="bi bi-question-circle me-1"></i> Help</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container-fluid">
            <h1 class="mb-4 text-dark">Schedules & Events</h1>

            <p class="text-muted mb-4">View and manage staff shifts, inmate movements, visitation schedules, and important facility events.</p>

            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header card-header-user d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">My Staff Schedule (Next 7 Days)</h5>
                            <button class="btn btn-sm btn-primary"><i class="bi bi-pencil-square me-2"></i> Edit My Availability</button>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div class="fw-bold">Mon, July 1:</div> Morning Shift (08:00 - 16:00) - Cell Block A
                                    <span class="badge bg-primary">Assigned</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div class="fw-bold">Tue, July 2:</div> Day Off
                                    <span class="badge bg-secondary">Free</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div class="fw-bold">Wed, July 3:</div> Afternoon Shift (16:00 - 00:00) - Perimeter Patrol
                                    <span class="badge bg-primary">Assigned</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div class="fw-bold">Thu, July 4:</div> Morning Shift (08:00 - 16:00) - Medical Escort Duty
                                    <span class="badge bg-primary">Assigned</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div class="fw-bold">Fri, July 5:</div> Day Off
                                    <span class="badge bg-secondary">Free</span>
                                </li>
                            </ul>
                            <div class="text-end mt-3">
                                <button class="btn btn-outline-primary"><i class="bi bi-calendar me-2"></i> View Full Staff Roster</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header card-header-user d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Inmate Schedules & Movements (Today)</h5>
                            <button class="btn btn-sm btn-info"><i class="bi bi-plus-circle me-2"></i> Log New Movement</button>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-bold">09:00 AM:</div> INM1001 Akinpelu - Court Appearance
                                        <small class="d-block text-muted">Escort required to High Court 1</small>
                                    </div>
                                    <span class="badge bg-warning">Upcoming</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-bold">10:30 AM:</div> INM1003 Fatima - Medical Checkup
                                        <small class="d-block text-muted">Ward C, Room 5 - Dr. Lena Khan</small>
                                    </div>
                                    <span class="badge bg-info">Scheduled</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-bold">02:00 PM:</div> INM1007 Usman - Visitor Meeting
                                        <small class="d-block text-muted">Visitor: Mrs. Halima Usman (Visitor Bay 3)</small>
                                    </div>
                                    <span class="badge bg-info">Scheduled</span>
                                </li>
                            </ul>
                            <div class="text-end mt-3">
                                <button class="btn btn-outline-info"><i class="bi bi-list-check me-2"></i> View All Inmate Activities</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header card-header-user d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Facility Events & Announcements</h5>
                            <button class="btn btn-sm btn-success"><i class="bi bi-megaphone-fill me-2"></i> Add New Event</button>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-bold">July 10:</div> Quarterly Fire Drill
                                        <small class="d-block text-muted">09:00 AM - All staff required to participate.</small>
                                    </div>
                                    <span class="badge bg-danger">Mandatory</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-bold">July 15:</div> Staff Training: Conflict De-escalation
                                        <small class="d-block text-muted">13:00 - 15:00 in Training Room 2. Sign-up required.</small>
                                    </div>
                                    <span class="badge bg-info">Optional</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-bold">July 20:</div> Facility Maintenance: Power Grid Check
                                        <small class="d-block text-muted">Minor power fluctuations expected between 11:00 AM - 12:00 PM.</small>
                                    </div>
                                    <span class="badge bg-secondary">Information</span>
                                </li>
                            </ul>
                            <div class="text-end mt-3">
                                <button class="btn btn-outline-success"><i class="bi bi-calendar-week me-2"></i> View All Events</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header card-header-user">
                            <h5 class="mb-0">Today's Key Activities</h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info" role="alert">
                                <i class="bi bi-info-circle me-2"></i> Today is **Monday, July 1, 2025**.
                            </div>
                            <ul class="list-group mb-3">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Staff Shift Change
                                    <span class="badge bg-dark rounded-pill">08:00 AM</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Cell Block A Check
                                    <span class="badge bg-dark rounded-pill">10:00 AM</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    INM1001 Court Appearance
                                    <span class="badge bg-danger rounded-pill">09:00 AM</span>
                                </li>
                            </ul>
                            <div class="text-end">
                                <button class="btn btn-primary"><i class="bi bi-calendar-fill me-2"></i> Open Full Calendar</button>
                            </div>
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