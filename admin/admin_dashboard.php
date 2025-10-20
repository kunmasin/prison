<?php
// admin_prisoner_records.php
session_start();

// Check if the user is logged in and is an admin
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== 'Admin') {
    header("location: ../login.php");
    exit;
}

// Include database connection
require_once '../config.php';
$current_username = htmlspecialchars($_SESSION["username"]);

// Fetch total users, prisoners, wardens, counsellors from DB
$total_users = $total_prisoners = $total_wardens = $total_counsellors = 0;


$result = $mysqli->query("SELECT COUNT(*) as count FROM prisoners");
if ($row = $result->fetch_assoc()) $total_prisoners = $row['count'];

$result = $mysqli->query("SELECT COUNT(*) as count FROM wardens");
if ($row = $result->fetch_assoc()) $total_wardens = $row['count'];

$result = $mysqli->query("SELECT COUNT(*) as count FROM counsellors");
if ($row = $result->fetch_assoc()) $total_counsellors = $row['count'];

$mysqli->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - PrisonGuard Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            display: flex;
            min-height: 100vh;
            background-color: #e9ecef;
        }
        #sidebar-admin {
            width: 280px;
            flex-shrink: 0;
            background-color: #212529;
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
            background-color: #dc3545;
            border-radius: 0;
        }
        #sidebar-admin .sidebar-heading {
            font-size: 1.4rem;
            padding: 0 25px 25px;
            color: white;
            font-weight: bold;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }
        #content-admin {
            flex-grow: 1;
            padding: 30px;
            background-color: #f8f9fa;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,.08);
            margin-bottom: 25px;
        }
        .navbar-admin {
            background-color: #ffffff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            border-radius: 8px;
        }
        .card-header-admin {
            background-color: #f0f2f5;
            border-bottom: 1px solid #dee2e6;
            font-weight: bold;
        }
    </style>
</head>
<body>

<?php include("admin_sidebar.php") ?>;
<div id="content-admin" class="d-flex flex-column">
    <nav class="navbar navbar-expand-lg navbar-admin rounded-3">
        <div class="container-fluid">
            <span class="navbar-brand text-dark fw-bold">Admin Dashboard</span>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar" aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="adminNavbar">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item me-3">
                        <a class="nav-link" href="#"><i class="bi bi-exclamation-circle-fill text-warning me-1"></i> Critical Alerts</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="bi bi-question-diamond me-1"></i> Admin Help</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="card text-white bg-dark">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-person-fill me-2"></i> Role & Time</h5>
                        <p class="card-text fs-3 fw-bold">Admin (Head of Prison)</p>
                        <p> <?= $time = date("Y-M-D, H-I-SA") ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card text-white bg-danger">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-people-fill me-2"></i> Total Inmates</h5>
                        <p class="card-text fs-3 fw-bold"><?= $total_prisoners ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card text-white bg-info">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-people-fill me-2"></i> Total Wardens</h5>
                        <p class="card-text fs-3 fw-bold"><?= $total_wardens ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card text-white bg-secondary">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-people-fill me-2"></i> Total Counsellors</h5>
                        <p class="card-text fs-3 fw-bold"><?= $total_counsellors ?></p>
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
