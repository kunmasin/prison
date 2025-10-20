<?php
// admin_prisoner_records.php
session_start();

// Check if the user is logged in, if not then redirect to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: ..\login.php");
    exit;
}

// Include database connection
require_once 'config.php';
$counsellor_username = htmlspecialchars($_SESSION["username"]);

$mysqli->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Admin - PrisonGuard Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body>
<?php include("counsellor_sidebar.php") ?>;


    <div id="content-admin" class="d-flex flex-column">
        <nav class="navbar navbar-expand-lg navbar-admin rounded-3">
            <div class="container-fluid">
                <span class="navbar-brand text-dark fw-bold">Counsellor Profile</span>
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
            <div class="card">
                <div class="card-header card-header-admin">
                    <h5 class="mb-0">Your Roles & Permissions</h5>
                </div>
                <div class="card-body">
                    <p><strong>Assigned Roles:</strong> <span class="badge bg-danger">Counsellor</span></p>
                    <p><strong>Effective Permissions:</strong></p>
                    <ul>
                        <li>Organizing Counselling Sessions</li>
                        <li>View Personal Profile</li>
                        <li>View Notifications from Head of Prison</li>
                        <li>Make and Send Reports to the Head of Prison</li>
                        <li>Mark Attendance for Counselling Sessions</li>
                    </ul>
                    <small class="text-muted">
                        For detailed permission breakdown, please visit the <a href="counsellor_permissions_roles.php" class="text-danger">Permissions & Roles</a> page.
                    </small>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>