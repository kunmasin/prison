<?php
session_start();
require_once '../config.php';

// Check if user is logged in and has the correct role
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || !in_array($_SESSION["role"], ['Counsellor'])) {
    header("location: ../login.php");
    exit;
}

$user_role = $_SESSION['role'];
$counsellor_username = $_SESSION['username'];

// Fetch general counselling sessions (not tied to specific prisoners)
$counsellings = [];
$query = "SELECT counsellor_fullName, subject, session_notes, created_at FROM counselling_sessions ORDER BY created_at DESC";
$result = $mysqli->query($query);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $counsellings[] = $row;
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
                <span class="navbar-brand text-dark fw-bold">Counsellor View Counsellings</span>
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

<div class="container">
    <?php if (count($counsellings) > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Counsellor</th>
                        <th>Subject</th>
                        <th>Notes</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($counsellings as $session): ?>
                        <tr>
                            <td><?= htmlspecialchars($session['counsellor_fullName']) ?></td>
                            <td><?= htmlspecialchars($session['subject']) ?></td>
                            <td><?= nl2br(htmlspecialchars($session['session_notes'])) ?></td>
                            <td><?= htmlspecialchars(date("d M Y H:i", strtotime($session['created_at']))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info">No counselling sessions found.</div>
    <?php endif; ?>
    <a href="<?= $user_role === 'Admin' ? '../admin/admin_dashboard.php' : 'prisoner_dashboard.php' ?>" class="btn btn-secondary mt-3">Back to Dashboard</a>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$mysqli->close();
?>
