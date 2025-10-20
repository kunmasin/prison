<?php
session_start(); // Start the session at the very beginning

// Database connection
// IMPORTANT: Replace with your actual database credentials
$host = 'localhost';
$db_user = 'root'; // Your database username
$db_pass = ''; // Your database password
$db_name = 'prison_management'; // Your database name

$mysqli = new mysqli($host, $db_user, $db_pass, $db_name);

// Check connection
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Check if user is logged in, if not, redirect to login page
if (!isset($_SESSION['staff_id'])) {
    header("Location: login.php"); // Assuming index.php is your login page
    exit();
}

$user_id = $_SESSION['staff_id']; // Get the logged-in user's ID from the session
$user_name = $_SESSION['username']; // Get username for display

$user_data = null;
$personal_info_message = '';
$personal_info_message_type = ''; // 'success' or 'danger'

$password_message = '';
$password_message_type = ''; // 'success' or 'danger'

// --- FETCH USER DATA ---
$sql_fetch_user = "SELECT staff_id, full_name, role, department, email, phone_number, password_hash FROM users WHERE staff_id = ?";
if ($stmt = $mysqli->prepare($sql_fetch_user)) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $user_data = $result->fetch_assoc();
    } else {
        // User not found, possibly corrupted session
        session_unset();
        session_destroy();
        header("Location: login.php");
        exit();
    }
    $stmt->close();
} else {
    // Error preparing statement
    $personal_info_message = "Error fetching user data: " . $mysqli->error;
    $personal_info_message_type = 'danger';
}

// --- HANDLE PERSONAL INFORMATION UPDATE ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_personal_info'])) {
    $new_email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $new_phone = htmlspecialchars($_POST['phone']);

    // Basic validation
    if (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $personal_info_message = "Invalid email format.";
        $personal_info_message_type = 'danger';
    } else {
        $sql_update_personal = "UPDATE users SET email = ?, phone_number = ? WHERE staff_id = ?";
        if ($stmt = $mysqli->prepare($sql_update_personal)) {
            $stmt->bind_param("ssi", $new_email, $new_phone, $user_id);
            if ($stmt->execute()) {
                $personal_info_message = "Personal information updated successfully!";
                $personal_info_message_type = 'success';
                // Update user_data array to reflect changes immediately
                $user_data['email'] = $new_email;
                $user_data['phone_number'] = $new_phone;
            } else {
                $personal_info_message = "Error updating personal information: " . $stmt->error;
                $personal_info_message_type = 'danger';
            }
            $stmt->close();
        } else {
            $personal_info_message = "Database error preparing personal info update: " . $mysqli->error;
            $personal_info_message_type = 'danger';
        }
    }
}

// --- HANDLE PASSWORD CHANGE ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['change_password'])) {
    $current_password = $_POST['currentPassword'];
    $new_password = $_POST['newPassword'];
    $confirm_password = $_POST['confirmPassword'];

    // Validate inputs
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $password_message = "All password fields are required.";
        $password_message_type = 'danger';
    } elseif (!password_verify($current_password, $user_data['password_hash'])) {
        $password_message = "Current password is incorrect.";
        $password_message_type = 'danger';
    } elseif ($new_password !== $confirm_password) {
        $password_message = "New password and confirmation do not match.";
        $password_message_type = 'danger';
    } elseif (strlen($new_password) < 8) { // Minimum password length
        $password_message = "New password must be at least 8 characters long.";
        $password_message_type = 'danger';
    }
    // You can add more complex password requirements here (e.g., strong regex)
    // elseif (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $new_password)) {
    //     $password_message = "Password must include uppercase, lowercase, number, and special character.";
    //     $password_message_type = 'danger';
    // }
    else {
        $hashed_new_password = password_hash($new_password, PASSWORD_DEFAULT);

        $sql_update_password = "UPDATE users SET password_hash = ? WHERE staff_id = ?";
        if ($stmt = $mysqli->prepare($sql_update_password)) {
            $stmt->bind_param("si", $hashed_new_password, $user_id);
            if ($stmt->execute()) {
                $password_message = "Password changed successfully!";
                $password_message_type = 'success';
            } else {
                $password_message = "Error changing password: " . $stmt->error;
                $password_message_type = 'danger';
            }
            $stmt->close();
        } else {
            $password_message = "Database error preparing password update: " . $mysqli->error;
            $password_message_type = 'danger';
        }
    }
}

// Close the connection (will be reopened by included files if needed, or handled at end of script)
// $mysqli->close(); // Keep open if other parts of the page need it. Better to close at the very end.

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - User - PrisonGuard Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        /* --- USER DASHBOARD COMMON STYLES (Copied from user_dashboard.html) --- */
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
        /* Overriding some common styles for user dashboard specifics */
        body {
            display: flex;
            min-height: 100vh;
            background-color: #f0f2f5;
        }
        #sidebar-user { /* Use the general #sidebar as you only have one */
            width: 280px; /* Adjust if needed */
            flex-shrink: 0;
            background-color: #343a40; /* Dark gray for user sidebar */
            color: white;
            padding-top: 20px;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            border-right: 1px solid rgba(0,0,0,0.2);
        }
        #sidebar .nav-link { /* Use the general #sidebar */
            color: rgba(255, 255, 255, 0.75);
            padding: 12px 25px;
            display: flex;
            align-items: center;
        }
        #sidebar .nav-link:hover, #sidebar .nav-link.active { /* Use the general #sidebar */
            color: white;
            background-color: #007bff; /* Bootstrap primary color for user theme */
            border-radius: 0;
        }
        #sidebar .sidebar-heading { /* Use the general #sidebar */
            font-size: 1.4rem;
            padding: 0 25px 25px;
            color: white;
            font-weight: bold;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }
        #content-user { /* This seems to be the main content wrapper */
            flex-grow: 1;
            padding: 30px;
            background-color: #ffffff;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,.08);
            margin-bottom: 25px;
        }
        .navbar-user {
            background-color: #ffffff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            border-radius: 8px;
        }
        .card-header-user {
            background-color: #e9ecef;
            border-bottom: 1px solid #dee2e6;
            font-weight: bold;
        }
        /* --- END COMMON STYLES --- */
    </style>
</head>
<body>

    <div id="sidebar" class="d-flex flex-column">
        <h3 class="sidebar-heading">PrisonGuard Pro</h3>
        <hr class="mx-3 my-2" style="border-color: rgba(255,255,255,0.2);">
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="user_dashboard.php" class="nav-link" aria-current="page">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="user_inmate_management.php" class="nav-link">
                    <i class="bi bi-people me-2"></i> Inmate Management
                </a>
            </li>
            <li>
                <a href="user_staff_management.php" class="nav-link">
                    <i class="bi bi-person-gear me-2"></i> Staff Management
                </a>
            </li>
            <li>
                <a href="user_schedules_events.php" class="nav-link">
                    <i class="bi bi-calendar-check me-2"></i> Schedules & Events
                </a>
            </li>
            <li>
                <a href="user_reports.php" class="nav-link">
                    <i class="bi bi-file-earmark-bar-graph me-2"></i> Reports
                </a>
            </li>
            <li>
                <a href="user_alerts_notifications.php" class="nav-link">
                    <i class="bi bi-bell me-2"></i> Alerts & Notifications
                </a>
            </li>
            <li>
                <a href="user_settings.php" class="nav-link">
                    <i class="bi bi-gear me-2"></i> Settings
                </a>
            </li>
            <li>
                <a href="user_profile.php" class="nav-link active"> <i class="bi bi-person-circle me-2"></i> My Profile
                </a>
            </li>
        </ul>
        <hr class="mx-3 my-2" style="border-color: rgba(255,255,255,0.2);">
        <div class="dropdown mx-3 mb-3">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="https://via.placeholder.com/32x32?text=U" alt="profile image" width="32" height="32" class="rounded-circle me-2">
                <strong><?php echo htmlspecialchars($user_data['full_name'] ?? 'User'); ?></strong>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark text-small shadow">
                <li><a class="dropdown-item" href="user_profile.php">Profile</a></li>
                <li><a class="dropdown-item" href="logout.php">Sign out</a></li>
            </ul>
        </div>
    </div>
    
    <div id="content-user" class="d-flex flex-column">
        <nav class="navbar navbar-expand-lg navbar-user rounded-3">
            <div class="container-fluid">
                <span class="navbar-brand text-dark fw-bold">User Dashboard</span>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#userNavbar" aria-controls="userNavbar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="userNavbar">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item me-3">
                            <a class="nav-link" href="user_alerts_notifications.php"><i class="bi bi-bell-fill text-warning me-1"></i> Notifications (<span class="badge bg-danger rounded-pill">0</span>)</a>
                            </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="bi bi-question-circle me-1"></i> Help</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container-fluid">
            <h1 class="mb-4 text-dark">My Profile</h1>

            <p class="text-muted mb-4">View and update your personal information and security settings.</p>

            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header card-header-user">
                            <h5 class="mb-0">Personal Information</h5>
                        </div>
                        <div class="card-body">
                            <?php if ($personal_info_message): ?>
                                <div class="alert alert-<?php echo $personal_info_message_type; ?> alert-dismissible fade show" role="alert">
                                    <?php echo $personal_info_message; ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif; ?>
                            <form method="POST" action="">
                                <input type="hidden" name="update_personal_info" value="1">
                                <div class="mb-3">
                                    <label for="fullName" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="fullName" value="<?php echo htmlspecialchars($user_data['full_name'] ?? ''); ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="staffID" class="form-label">Staff ID</label>
                                    <input type="text" class="form-control" id="staffID" value="<?php echo htmlspecialchars($user_data['staff_id'] ?? ''); ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="role" class="form-label">Role</label>
                                    <input type="text" class="form-control" id="role" value="<?php echo htmlspecialchars($user_data['role'] ?? ''); ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="department" class="form-label">Department</label>
                                    <input type="text" class="form-control" id="department" value="<?php echo htmlspecialchars($user_data['department'] ?? ''); ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user_data['email'] ?? ''); ?>">
                                </div>
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($user_data['phone_number'] ?? ''); ?>">
                                </div>
                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i> Save Changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header card-header-user">
                            <h5 class="mb-0">Security Settings</h5>
                        </div>
                        <div class="card-body">
                            <h6 class="mb-3">Change Password</h6>
                            <?php if ($password_message): ?>
                                <div class="alert alert-<?php echo $password_message_type; ?> alert-dismissible fade show" role="alert">
                                    <?php echo $password_message; ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif; ?>
                            <form method="POST" action="">
                                <input type="hidden" name="change_password" value="1">
                                <div class="mb-3">
                                    <label for="currentPassword" class="form-label">Current Password</label>
                                    <input type="password" class="form-control" id="currentPassword" name="currentPassword" required>
                                </div>
                                <div class="mb-3">
                                    <label for="newPassword" class="form-label">New Password</label>
                                    <input type="password" class="form-control" id="newPassword" name="newPassword" required>
                                </div>
                                <div class="mb-3">
                                    <label for="confirmPassword" class="form-label">Confirm New Password</label>
                                    <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" required>
                                </div>
                                <div class="text-end">
                                    <button type="submit" class="btn btn-warning"><i class="bi bi-key-fill me-2"></i> Change Password</button>
                                </div>
                            </form>

                            <hr class="my-4">

                            <h6 class="mb-3">Two-Factor Authentication (2FA)</h6>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <p class="mb-0">2FA Status: <span class="badge bg-secondary">Not Configured</span></p>
                                <button class="btn btn-outline-primary btn-sm"><i class="bi bi-shield-lock me-2"></i> Enable 2FA</button>
                            </div>
                            <small class="text-muted">Two-factor authentication adds an extra layer of security to your account.</small>
                            <div class="text-end mt-3">
                                <button class="btn btn-info"><i class="bi bi-qr-code me-2"></i> Manage 2FA</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header card-header-user">
                    <h5 class="mb-0">Your Permissions Overview</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">Your current role **<?php echo htmlspecialchars($user_data['role'] ?? 'N/A'); ?>** grants you the following key permissions:</p>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><i class="bi bi-check-circle-fill text-success me-2"></i> View Inmate Records</li>
                        <li class="list-group-item"><i class="bi bi-check-circle-fill text-success me-2"></i> Log Inmate Movements</li>
                        <li class="list-group-item"><i class="bi bi-check-circle-fill text-success me-2"></i> Record Visitor Check-ins</li>
                        <li class="list-group-item"><i class="bi bi-check-circle-fill text-success me-2"></i> Submit Incident Reports</li>
                        <?php if (isset($user_data['role']) && $user_data['role'] === 'Administrator'): ?>
                        <li class="list-group-item"><i class="bi bi-check-circle-fill text-success me-2"></i> Manage User Accounts</li>
                        <li class="list-group-item"><i class="bi bi-check-circle-fill text-success me-2"></i> Access System Settings</li>
                        <?php else: ?>
                        <li class="list-group-item"><i class="bi bi-x-circle-fill text-danger me-2"></i> Manage User Accounts (Admin Only)</li>
                        <li class="list-group-item"><i class="bi bi-x-circle-fill text-danger me-2"></i> Access System Settings (Admin Only)</li>
                        <?php endif; ?>
                    </ul>
                    <small class="text-muted mt-3 d-block">For detailed permissions, contact your administrator.</small>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
<?php
// Close the database connection at the very end of the script
if (isset($mysqli)) {
    $mysqli->close();
}
?>