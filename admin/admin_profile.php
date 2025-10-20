<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: ../login.php");
    exit;
}

$admin_id = $_SESSION["id"];
$success_msg = $error_msg = "";


// Update Profile Info
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_profile"])) {
    $fullName = trim($_POST["fullName"]);
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $phoneNumber = trim($_POST["phoneNumber"]);
    $role = trim($_POST["role"]);

    $stmt = $mysqli->prepare("UPDATE head_of_prison SET fullName=?, username=?, email=?, phoneNumber=?, role=? WHERE admin_id=?");
    $stmt->bind_param("sssssi", $fullName, $username, $email, $phoneNumber, $role, $admin_id);

    if ($stmt->execute()) {
        $success_msg = "Profile updated successfully.";
    } else {
        $error_msg = "Failed to update profile.";
    }
}

// Change Password
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["change_password"])) {
    $current_password = $_POST["current_password"];
    $new_password = $_POST["new_password"];
    $confirm_password = $_POST["confirm_password"];

    // Fetch old password
    $stmt = $mysqli->prepare("SELECT passwords FROM head_of_prison WHERE admin_id=?");
    $stmt->bind_param("i", $admin_id);
    $stmt->execute();
    $stmt->bind_result($db_password_hash);
    $stmt->fetch();
    $stmt->close();

    if (password_verify($current_password, $db_password_hash)) {
        if ($new_password === $confirm_password) {
            $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $mysqli->prepare("UPDATE head_of_prison SET passwords=? WHERE admin_id=?");
            $stmt->bind_param("si", $new_password_hash, $admin_id);
            if ($stmt->execute()) {
                $success_msg = "Password changed successfully.";
            } else {
                $error_msg = "Error updating password.";
            }
        } else {
            $error_msg = "New passwords do not match.";
        }
    } else {
        $error_msg = "Current password is incorrect.";
    }
}

// Fetch admin details
$stmt = $mysqli->prepare("SELECT fullName, username, email, phoneNumber, role FROM head_of_prison WHERE admin_id=?");
$stmt->bind_param("s", $admin_id);
$stmt->execute();
$stmt->bind_result($fullName, $username, $email, $phoneNumber, $role);
$stmt->fetch();
$stmt->close();

$current_username = htmlspecialchars($_SESSION["username"]);

$mysqli->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Admin - PrisonGuard Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body>
<?php include("admin_sidebar.php") ?>;


    <div id="content-admin" class="d-flex flex-column">
        <nav class="navbar navbar-expand-lg navbar-admin rounded-3">
            <div class="container-fluid">
                <span class="navbar-brand text-dark fw-bold">Admin Profile</span>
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

            <div class="row">
                <div class="col-lg-12 mb-4">
                    <div class="card">
                        <div class="card-header card-header-admin">
                            <h5 class="mb-0">Personal Information</h5>
                        </div>
                        <?php if ($success_msg): ?>
    <div class="alert alert-success"><?= $success_msg ?></div>
<?php endif; ?>

<?php if ($error_msg): ?>
    <div class="alert alert-danger"><?= $error_msg ?></div>
<?php endif; ?>

                        <div class="card-body">
                            <form method="post">
                                <div class="row mb-3">
                                    <input type="hidden" name="update_profile" value="1">
                                    <div class="col-md-6">
                                        <label for="full Name" class="form-label">Full Name</label>
                                        <input type="text" class="form-control" name="fullName" value="<?= htmlspecialchars($fullName) ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="username" class="form-label">username</label>
                                        <input type="text" class="form-control" name="username" value="<?= htmlspecialchars($username) ?>" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="email" class="form-label">Email Address</label>
                                        <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($email) ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="phoneNumber" class="form-label">Phone Number</label>
                                        <input type="tel" class="form-control" name="phoneNumber" value="<?= htmlspecialchars($phoneNumber) ?>">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="role" class="form-label">Role</label>
                                    <input type="text" class="form-control" name="role" value="<?= htmlspecialchars($role) ?>">
                                </div>
                                <div class="text-end">
                                    <button type="submit" class="btn btn-danger"><i class="bi bi-save me-2"></i> Save Changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!--<div class="col-lg-4 mb-4">
                    <div class="card h-100 text-center">
                        <div class="card-body d-flex flex-column justify-content-center align-items-center">
                            <img src="..\admin_image.jpg" alt="Admin Avatar" class="rounded-circle img-fluid mb-3 border border-3 border-danger p-1">
                            <h4 class="mb-1">Admin User</h4>
                            <p class="text-muted">Administrator</p>
                            <p class="small text-secondary">Joined: January 1, 2023</p>
                            <button class="btn btn-outline-danger btn-sm mt-2"><i class="bi bi-image me-2"></i> Change Avatar</button>
                        </div>
                    </div>
                </div> -->
            </div>

            <div class="card mb-4">
                <div class="card-header card-header-admin">
                    <h5 class="mb-0">Account Security</h5>
                </div>
                <div class="card-body">
                    <form method="post">
                            <input type="hidden" name="change_password" value="1">

                        <div class="mb-3">
                            <label for="currentPassword" class="form-label">Current Password</label>
                            <input type="password" class="form-control" name="current_password" required>
                        </div>
                        <div class="mb-3">
                            <label for="newPassword" class="form-label">New Password</label>
                            <input type="password" class="form-control" name="new_password" required>
                        </div>
                        <div class="mb-3">
                            <label for="confirmPassword" class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" name="confirm_password" required>
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-danger"><i class="bi bi-key-fill me-2"></i> Change Password</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header card-header-admin">
                    <h5 class="mb-0">Your Roles & Permissions</h5>
                </div>
                <div class="card-body">
                    <p><strong>Assigned Roles:</strong> <span class="badge bg-danger">Administrator</span></p>
                    <p><strong>Effective Permissions:</strong></p>
                    <ul>
                        <li>Full System Configuration Access</li>
                        <li>User Account Creation & Management</li>
                        <li>View & Export All Reports</li>
                        <li>Access Audit Logs</li>
                        <li>...and more.</li>
                    </ul>
                    <small class="text-muted">
                        For detailed permission breakdown, please visit the <a href="admin_permissions_roles.html" class="text-danger">Permissions & Roles</a> page.
                    </small>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
