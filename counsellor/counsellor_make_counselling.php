<?php
session_start();
require_once '../config.php';

// Redirect unauthorized users
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== 'Counsellor') {
    header("location: ../login.php");
    exit;
}

$counsellor_username = $_SESSION["username"];
$message = "";

// Get counsellor ID and full name from DB
$counsellor_id = 0;
$counsellor_fullName = '';

$stmt = $mysqli->prepare("SELECT id, fullName FROM counsellors WHERE username = ?");
$stmt->bind_param("s", $counsellor_username);
$stmt->execute();
$stmt->bind_result($counsellor_id, $counsellor_fullName);
$stmt->fetch();
$stmt->close();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $subject = trim($_POST['subject']);
    $report = trim($_POST['report']);

    if ($subject && $report) {
        $stmt = $mysqli->prepare("INSERT INTO counselling_sessions (counsellor_fullName, subject, session_notes, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("sss", $counsellor_fullName, $subject, $report);

        if ($stmt->execute()) {
            $message = "<div class='alert alert-success'>Counselling submitted successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger'>Error: " . $stmt->error . "</div>";
        }

        $stmt->close();
    } else {
        $message = "<div class='alert alert-warning'>All fields are required.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Make Counselling - PrisonGuard Pro</title>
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
        }
        #sidebar-admin .nav-link:hover, #sidebar-admin .nav-link.active {
            color: white;
            background-color: #dc3545;
        }
        #content-user {
            flex-grow: 1;
            padding: 30px;
            background-color: #f8f9fa;
        }
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,.08);
            margin-bottom: 25px;
        }
    </style>
</head>
<body>

    <?php include("counsellor_sidebar.php"); ?>
<div id="content-admin" class="d-flex flex-column">
        <nav class="navbar navbar-expand-lg navbar-admin rounded-3">
            <div class="container-fluid">
                <span class="navbar-brand text-dark fw-bold">Counsellor Submit Counselling Report</span>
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

        <div class="card">
            <div class="card-body">
                <?= $message ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Subject</label>
                        <input type="text" name="subject" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Counselling Notes</label>
                        <textarea name="report" class="form-control" rows="6" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Submit Counselling</button>
                    <a href="counsellor_dashboard.php" class="btn btn-secondary">Back</a>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>

<?php
if (isset($mysqli)) {
    $mysqli->close();
}
?>
