<?php
require 'config.php';
session_start();

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("Location: ../login.php");
    exit;
}


$id = $_GET['id'] ?? null;
$role = $_GET['role'] ?? null;
$current_username = $_SESSION['username'];
if (!$id || !$role || !in_array($role, ['prisoner', 'warden', 'counselor'])) {
    echo "<div class='alert alert-danger'>Invalid user ID or role.</div>";
    exit();
}

// Map roles to their corresponding table and ID column
$tableMap = [
    'prisoner' => ['table' => 'prisoners', 'id_column' => 'prisoners_id'],
    'warden' => ['table' => 'wardens', 'id_column' => 'warden_unique_id'],
    'counselor' => ['table' => 'counsellors', 'id_column' => 'counsellor_unique_id']
];

$table = $tableMap[$role]['table'];
$idColumn = $tableMap[$role]['id_column'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $newRole = $_POST['role']; // Optional: if you want to allow role update

    $stmt = $mysqli->prepare("UPDATE $table SET username = ?, email = ?, role = ? WHERE $idColumn = ?");
    $stmt->bind_param("sssi", $username, $email, $newRole, $id);
    $stmt->execute();

    header("Location: admin_user_management.php");
    exit();
} else {
    $stmt = $mysqli->prepare("SELECT username, email, role FROM $table WHERE $idColumn = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include("admin_sidebar.php") ?>;
    <div id="content-admin" class="d-flex flex-column">
    <nav class="navbar navbar-expand-lg navbar-admin rounded-3">
        <div class="container-fluid">
            <span class="navbar-brand text-dark fw-bold">Admin Edit User Information</span>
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


<div class="container mt-5">
    <h2>Edit <?= ucfirst($role) ?> Info</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-control">
                <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                <option value="counselor" <?= $user['role'] === 'counselor' ? 'selected' : '' ?>>Counselor</option>
                <option value="prisoner" <?= $user['role'] === 'prisoner' ? 'selected' : '' ?>>Prisoner</option>
                <option value="warden" <?= $user['role'] === 'warden' ? 'selected' : '' ?>>Warden</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update User</button>
        <a href="admin_user_management.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>
