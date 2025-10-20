<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== 'Counsellor') {
    header("Location: ../login.php");
    exit;
}

$counsellor_username = $_SESSION["username"];
$counsellor_fullName = "";

// Fetch counsellor full name
$stmt = $mysqli->prepare("SELECT fullName FROM counsellors WHERE username = ?");
$stmt->bind_param("s", $counsellor_username);
$stmt->execute();
$stmt->bind_result($counsellor_fullName);
$stmt->fetch();
$stmt->close();

// Fetch all prisoners
$prisoners = [];
$result = $mysqli->query("SELECT fullName FROM prisoners");
while ($row = $result->fetch_assoc()) {
    $prisoners[] = $row['fullName'];
}

$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $date = $_POST['date'] ?? date("Y-m-d");

    foreach ($_POST['attendance'] as $name => $status) {
        $remarks = $_POST['remarks'][$name] ?? '';
        $stmt = $mysqli->prepare("INSERT INTO attendance (prisoner_fullName, counsellor_fullName, date, status, remarks) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $counsellor_fullName, $date, $status, $remarks);
        $stmt->execute();
        $stmt->close();
    }

    $message = "<div class='alert alert-success'>Attendance submitted for all selected prisoners.</div>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Attendance - Prisoners</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
        <?php include("counsellor_sidebar.php"); ?>
<div id="content-admin" class="d-flex flex-column">
        <nav class="navbar navbar-expand-lg navbar-admin rounded-3">
            <div class="container-fluid">
                <span class="navbar-brand text-dark fw-bold">Counsellor Mark Attendance (<?= date('Y-m-d') . " / ". date('h:i:sa'); ?>)</span>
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
    <?= $message ?>
    <form method="POST">
        <input type="hidden" name="date" value="<?= date('Y-m-d') ?>">
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Prisoner Name</th>
                        <th>Status</th>
                        <th>Remarks (Optional)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($prisoners as $name): ?>
                        <tr>
                            <td><?= htmlspecialchars($name) ?></td>
                            <td>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="attendance[<?= $name ?>]" value="Present" required>
                                    <label class="form-check-label">Present</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="attendance[<?= $name ?>]" value="Absent" required>
                                    <label class="form-check-label">Absent</label>
                                </div>
                            </td>
                            <td>
                                <input type="text" name="remarks[<?= $name ?>]" class="form-control" placeholder="Optional">
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <button class="btn btn-success">Submit Attendance</button>
    </form>
</div>
</body>
</html>
