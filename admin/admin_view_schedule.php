<?php
session_start();
require_once 'config.php';

if ($_SESSION["role"] !== 'Admin') {
    header("Location: ../login.php");
    exit;
}

// Handle filters
$filter_date = $_GET['schedule_date'] ?? '';
$filter_counsellor = $_GET['counsellor_fullName'] ?? '';
$filter_prisoner = $_GET['prisoner_fullName'] ?? '';

// Build SQL with optional filters
$sql = "SELECT s.*, c.fullName AS counsellor_name, p.fullName AS prisoner_name 
        FROM counsellor_schedule s 
        LEFT JOIN counsellors c ON s.counsellor_fullName = c.fullName 
        LEFT JOIN prisoners p ON s.prisoner_fullName = p.fullName 
        WHERE 1=1";

if (!empty($filter_date)) {
    $sql .= " AND s.schedule_date = '$filter_date'";
}
if (!empty($filter_counsellor)) {
    $sql .= " AND s.counsellor_fullName = '$filter_counsellor'";
}
if (!empty($filter_prisoner)) {
    $sql .= " AND s.prisoner_fullName = '$filter_prisoner'";
}

$sql .= " ORDER BY s.schedule_date DESC, s.schedule_time DESC";

$result = $mysqli->query($sql);

// Fetch dropdown options
$counsellors = $mysqli->query("SELECT id, fullName FROM counsellors WHERE role = 'Counsellor'");
$prisoners = $mysqli->query("SELECT id, fullName FROM prisoners");
$current_username = $_SESSION["username"];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Filter Counsellor Schedules</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include("admin_sidebar.php") ?>;

    <div id="content-admin" class="d-flex flex-column">
        <nav class="navbar navbar-expand-lg navbar-admin rounded-3">
            <div class="container-fluid">
                <span class="navbar-brand text-dark fw-bold">Admin Filter Counselling Schedules</span>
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
<div class="container bg-white shadow p-4 rounded">

    <!-- Filter Form -->
    <form method="get" class="row g-3 mb-4">
        <div class="col-md-3">
            <label>Date</label>
            <input type="date" name="schedule_date" value="<?= htmlspecialchars($filter_date) ?>" class="form-control">
        </div>
        <div class="col-md-3">
            <label>Counsellor</label>
            <select name="counsellor_id" class="form-select">
                <option value="">-- All --</option>
                <?php while ($c = $counsellors->fetch_assoc()): ?>
                    <option value="<?= $c['id'] ?>" <?= $filter_counsellor == $c['id'] ? 'selected' : '' ?>>
                        <?= $c['fullName'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label>Prisoner</label>
            <select name="prisoner_id" class="form-select">
                <option value="">-- All --</option>
                <?php while ($p = $prisoners->fetch_assoc()): ?>
                    <option value="<?= $p['id'] ?>" <?= $filter_prisoner == $p['id'] ? 'selected' : '' ?>>
                        <?= $p['fullName'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">Apply Filters</button>
        </div>
    </form>

    <!-- Results Table -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Date</th><th>Time</th><th>Counsellor</th><th>Prisoner</th><th>Type</th><th>Location</th><th>Remarks</th><th>Date Created</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['schedule_date'] ?></td>
                    <td><?= $row['schedule_time'] ?></td>
                    <td><?= $row['counsellor_name'] ?></td>
                    <td><?= $row['prisoner_name'] ?? 'General Session' ?></td>
                    <td><?= ucfirst($row['session_type']) ?></td>
                    <td><?= $row['location'] ?></td>
                    <td><?= $row['remarks'] ?></td>
                    <td><?= $row['created_at']?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7" class="text-center">No schedules found</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
