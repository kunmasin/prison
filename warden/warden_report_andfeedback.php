<?php
// warden_reports.php
session_start();
require_once '../config.php'; // Adjust path as needed

// Redirect if not logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: ../login.php");
    exit;
}

$current_username = $_SESSION['username'];
$warden_username = $_SESSION['username'];
// Fetch all reports by this warden
$stmt = $mysqli->prepare("SELECT * FROM warden_reports WHERE warden_username = ? ORDER BY submitted_at DESC");
$stmt->bind_param("s", $warden_username);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Warden Page</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"></head>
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
        /* Overriding some common styles for user dashboard specifics */
        body {
            display: flex;
            min-height: 100vh;
            background-color: #f0f2f5;
        }
        #sidebar-user { /* Use the general #sidebar as you only have one */
            width: 280px; /* Adjust if needed */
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
        #sidebar .nav-link { /* Use the general #sidebar */
            color: rgba(255, 255, 255, 0.75);
            padding: 12px 25px;
            display: flex;
            align-items: center;
        }
        #sidebar .nav-link:hover, #sidebar .nav-link.active { /* Use the general #sidebar */
            color: white;
            background-color: #007bff; /* Bootstrap primary color for user theme */
            border-radius: 0;
        }
        #sidebar .sidebar-heading { /* Use the general #sidebar */
            font-size: 1.4rem;
            padding: 0 25px 25px;
            color: white;
            font-weight: bold;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }
        #content-user { /* This seems to be the main content wrapper */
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
<body class="bg-light">
<?php include("warden_sidebar.php"); ?>    
<div id="content-user" class="d-flex flex-column">
        <nav class="navbar navbar-expand-lg navbar-user rounded-3">
            <div class="container-fluid">
                <span class="navbar-brand text-dark fw-bold">Warden Reports & Head of Prison Replies</span>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#userNavbar" aria-controls="userNavbar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="userNavbar">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item me-3">
                            <a class="nav-link" href="user_alerts_notifications.php"><i class="bi bi-bell-fill text-warning me-1"></i> Notifications </a>
                            </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="bi bi-question-circle me-1"></i> Help</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

    <?php if ($result && $result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover bg-white">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Subject</th>
                        <th>Report</th>
                        <th>Submitted At</th>
                        <th>Admin Reply</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['subject']) ?></td>
                        <td><?= nl2br(htmlspecialchars($row['report_content'])) ?></td>
                        <td><?= $row['submitted_at'] ?></td>
                        <td>
                            <?php if (!empty($row['admin_reply'])): ?>
                                <span class="text-success"><?= nl2br(htmlspecialchars($row['admin_reply'])) ?></span>
                            <?php else: ?>
                                <span class="text-muted">No reply yet</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info">You have not submitted any reports yet.</div>
    <?php endif; ?>
</div>
</body>
</html>

<?php
$stmt->close();
$mysqli->close();
?>
