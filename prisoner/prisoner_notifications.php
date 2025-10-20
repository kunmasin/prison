<?php
session_start();
require_once 'config.php';

$prisoner_fullName = $_SESSION["fullName"];

$sql = "SELECT * FROM notifications 
        WHERE prisoner_fullName = ? OR prisoner_fullName IS NULL 
        ORDER BY created_at DESC";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("s", $prisoner_fullName);
$stmt->execute();
$result = $stmt->get_result();

$current_username = htmlspecialchars($_SESSION["username"]);
$current_user_role = htmlspecialchars($_SESSION["role"]);
$mysqli->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prisoner Page</title>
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

    <?php include("prisoner_sidebar.php"); ?>


    <div id="content" class="d-flex flex-column">
        <nav class="navbar navbar-expand-lg navbar-dashboard rounded-3">
            <div class="container-fluid">
                                <span class="navbar-brand text-dark fw-bold">Prisoner Counselling and other Notifications</span>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#dashboardNavbar" aria-controls="dashboardNavbar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="dashboardNavbar">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item me-3">
                            <a class="nav-link" href="prisoner_notifications.php"><i class="bi bi-bell-fill text-warning me-1"></i>  Messages</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="bi bi-question-circle me-1"></i> Help</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

<ul class="list-group">
<?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
        <li class="list-group-item <?= $row['is_read'] ? '' : 'fw-bold' ?>">
            <?= htmlspecialchars($row['message']) ?><br>
            <small class="text-danger"> This Message was sent by: <?= $row['created_at'] ?></small>
        </li>
    <?php endwhile; ?>
<?php else: ?>
    <li class="list-group-item text-muted">No notifications yet.</li>
<?php endif; ?>
</ul>
</div>
</html>