<?php
require_once '../config.php';
session_start();
$current_username = $_SESSION["username"];
// Redirect unauthorized users
if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== 'Admin') {
    header("Location: ../login.php");
    exit;
}

// Fetch attendance data
$result = $mysqli->query("SELECT prisoner_fullName, counsellor_fullName, date, status, remarks FROM attendance ORDER BY date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - PrisonGuard Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

</head>
<body>
   <?php include("admin_sidebar.php") ?>;
   <div id="content-admin" class="d-flex flex-column">
    <nav class="navbar navbar-expand-lg navbar-admin rounded-3">
        <div class="container-fluid">
            <span class="navbar-brand text-dark fw-bold">Admin View Attendance</span>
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


<div class="container">

    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>Date</th>
                <th>Prisoner Name</th>
                <th>Counsellor</th>
                <th>Status</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['date']) ?></td>
                    <td><?= htmlspecialchars($row['prisoner_fullName']) ?></td>
                    <td><?= htmlspecialchars($row['counsellor_fullName']) ?></td>
                    <td>
                        <span class="badge bg-<?= $row['status'] === 'Present' ? 'success' : 'danger' ?>">
                            <?= $row['status'] ?>
                        </span>
                    </td>
                    <td><?= htmlspecialchars($row['remarks']) ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5" class="text-center">No attendance records found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
