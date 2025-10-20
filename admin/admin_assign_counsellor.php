<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION['role'] !== 'Admin') {
    header("location: ../login.php");
    exit;
}
$current_username = $_SESSION["username"];
$message = "";

// Fetch all counsellors
$counsellors = [];
$result = $mysqli->query("SELECT id, fullName, username FROM counsellors");
while ($row = $result->fetch_assoc()) {
    $counsellors[] = $row;
}

// Fetch all prisoners
$prisoners = [];
$result = $mysqli->query("SELECT id, fullName, username FROM prisoners");
while ($row = $result->fetch_assoc()) {
    $prisoners[] = $row;
}

// Assign prisoner to counsellor
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $counsellor_id = intval($_POST['counsellor_id']);
    $prisoner_id = intval($_POST['prisoner_id']);

    if ($counsellor_id > 0 && $prisoner_id > 0) {
        // Get counsellor_username
        $stmt = $mysqli->prepare("SELECT fullName FROM counsellors WHERE id = ?");
        $stmt->bind_param("i", $counsellor_id);
        $stmt->execute();
        $stmt->bind_result($counsellor_name);
        $stmt->fetch();
        $stmt->close();

        // Get prisoner_username
        $stmt = $mysqli->prepare("SELECT fullName FROM prisoners WHERE id = ?");
        $stmt->bind_param("i", $prisoner_id);
        $stmt->execute();
        $stmt->bind_result($prisoner_name);
        $stmt->fetch();
        $stmt->close();

        // Now insert into the assignments table
        $stmt = $mysqli->prepare("INSERT INTO counsellor_assignments (counsellor_id, prisoner_id, counsellor_name, prisoner_name) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $counsellor_id, $prisoner_id, $counsellor_name, $prisoner_name);

        if ($stmt->execute()) {
            $message = "<div class='alert alert-success'>Prisoner successfully assigned to counsellor.</div>";
        } else {
            $message = "<div class='alert alert-danger'>Assignment failed. Possibly already assigned.</div>";
        }

        $stmt->close();
    } else {
        $message = "<div class='alert alert-warning'>Both fields are required.</div>";
    }
}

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
                <span class="navbar-brand text-dark fw-bold">Admin Assign Counsellor</span>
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
             <button class="btn btn-primary"><a href="admin_assigned.php">View Assigned Ones</a></button>
    <?php echo $message; ?>
    <form method="POST" class="mt-4">
        <div class="mb-3">
            <label class="form-label">Select Counsellor</label>
            <select name="counsellor_id" class="form-select" required>
                <option value="">-- Select Counsellor --</option>
                <?php foreach ($counsellors as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['fullName']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Select Prisoner</label>
            <select name="prisoner_id" class="form-select" required>
                <option value="">-- Select Prisoner --</option>
                <?php foreach ($prisoners as $p): ?>
                    <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['fullName']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Assign</button>
        <a href="admin_dashboard.php" class="btn btn-secondary">Back</a>
    </form>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
<?php
$mysqli->close();
?>
