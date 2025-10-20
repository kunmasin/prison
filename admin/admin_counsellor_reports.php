<?php
// admin_reports.php
session_start();

// Check if the user is logged in, if not then redirect to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: ..\login.php");
    exit;
}
require_once 'config.php';

// Fetch all reports submitted by wardens
$sql = "SELECT * FROM counsellor_reports ORDER BY submitted_at DESC";
$result = $mysqli->query($sql);

// Include database connection
$current_username = htmlspecialchars($_SESSION["username"]);

$mysqli->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support - Admin - PrisonGuard Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body>

<?php include("admin_sidebar.php") ?>;


    <div id="content-admin" class="d-flex flex-column">
        <nav class="navbar navbar-expand-lg navbar-admin rounded-3">
            <div class="container-fluid">
                <span class="navbar-brand text-dark fw-bold">Admin View Counsellors Reports</span>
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
        <?php if ($result && $result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Counsellor</th>
                            <th>Subject</th>
                            <th>Report</th>
                            <th>Date Submitted</th>
                            <th>Reply</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['counsellor_username']) ?></td>
                            <td><?= htmlspecialchars($row['subject']) ?></td>
                            <td><?= nl2br(htmlspecialchars($row['report_content'])) ?></td>
                            <td><?= htmlspecialchars($row['submitted_at']) ?></td>
                            <td>
                                <?php if (!empty($row['admin_reply'])): ?>
                                    <div class="alert alert-info">Reply: <?= nl2br(htmlspecialchars($row['admin_reply'])) ?></div>
                                <?php else: ?>
                                    <form method="POST" action="admin_reply_report.php">
                                        <input type="hidden" name="report_id" value="<?= $row['id'] ?>">
                                        <input type="hidden" name="report_type" value="counsellor"> <!-- or "counsellor" -->
                                        <textarea name="admin_reply" class="form-control mb-2" placeholder="Write your reply..." required></textarea>
                                        <button type="submit" class="btn btn-sm btn-success">Send Reply</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info">No reports submitted yet.</div>
        <?php endif; ?>

        <a href="admin_dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>