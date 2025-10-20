<?php
// admin_prisoner_records.php

//error_reporting(E_ALL);
//ini_set('display_errors', 1);
session_start();

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: ../login.php");
    exit;
}

$sn = 1;

require_once 'config.php';
$current_username = htmlspecialchars($_SESSION["username"]);

// Fetch all users from prisoners, wardens, and counselors
$sql = "
SELECT 
    prisoners_id AS id, fullName, username, email, role, age, address, crime, sentence_years, phoneNumber, created_at, 'prisoner' AS user_type 
FROM prisoners
UNION ALL
SELECT 
    warden_unique_id AS id, fullName, username, email, role, NULL AS age, address, NULL AS crime, NULL AS sentence_years, phoneNumber, created_at, 'warden' AS user_type 
FROM wardens
UNION ALL
SELECT 
    counsellor_unique_id AS id, fullName, username, email, role, NULL AS age, address, NULL AS crime, NULL AS sentence_years, phoneNumber, created_at, 'counselor' AS user_type 
FROM counsellors
ORDER BY id ASC
";

$result = $mysqli->query($sql);
$mysqli->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Admin - PrisonGuard Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body>

   <?php include("admin_sidebar.php") ?>;

<div id="content-admin" class="d-flex flex-column">
    <nav class="navbar navbar-expand-lg navbar-admin rounded-3">
        <div class="container-fluid">
            <span class="navbar-brand text-dark fw-bold">Admin User Management</span>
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
        <div class="card">
            <div class="card-header card-header-admin d-flex justify-content-between align-items-center">
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Full Name</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Age</th>
                                <th>Crime</th>
                                <th>Sentence Years</th>
                                <th>Address</th>
                                <th>Date Joined</th>
                              <!--  <th>Actions</th> -->
                            </tr>
                        </thead>
                        <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $sn++; ?></td>
                                    <td><?= htmlspecialchars($row['id']) ?></td>
                                    <td><?= htmlspecialchars($row['fullName'])?></td>
                                    <td><?= htmlspecialchars($row['username']) ?></td>
                                    <td><?= htmlspecialchars($row['email']) ?></td>
                                    <td><?= ucfirst($row['role']) ?></td>
                                    <td><?= htmlspecialchars($row['age']) ?></td>
                                    <td><?= htmlspecialchars($row['crime']) ?></td>
                                    <td><?= htmlspecialchars($row['sentence_years']) ?></td>
                                    <td><?= htmlspecialchars($row['address']) ?></td>


                                    <td><?= htmlspecialchars($row['created_at'] ?? 'Never') ?></td>
                                <!--<td>
                                        <a href="admin_edit_user.php?id=<?= htmlspecialchars($row['id']) ?>&role=<?= $row['user_type'] ?>" class="btn btn-sm btn-primary me-1">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="admin_delete_user.php?id=<?= htmlspecialchars($row['id']) ?>&role=<?= $row['user_type'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this user?');">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td> -->
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="7" class="text-center">No users found.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
