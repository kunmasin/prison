<?php
// admin_prisoner_records.php
session_start();
require_once 'config.php';
$personal_info_message = "";
$personal_info_message_type = "";

// Check if the user is logged in, if not then redirect to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: ../login.php");
    exit;
}

// Include database connection
$current_username = htmlspecialchars($_SESSION["username"]);
$current_user_role = htmlspecialchars($_SESSION["role"]);


// --- FETCH USER DATA ---
$user_id = $_SESSION["id"];
$sql_fetch_user = "SELECT prisoners_id, fullName, role, email, phoneNumber FROM prisoners WHERE prisoners_id = ?";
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
        header("Location: ../login.php");
        exit();
    }
    $stmt->close();
} else {
    // Error preparing statement
    $personal_info_message = "Error fetching user data: " . $mysqli->error;
    $personal_info_message_type = 'danger';
}

// Close the database connection
// Close the connection (will be reopened by included files if needed, or handled at end of script)
// $mysqli->close(); // Keep open if other parts of the page need it. Better to close at the very end.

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

    <?php include("prisoner_sidebar.php"); ?>
    
    <div id="content-user" class="d-flex flex-column">
        <nav class="navbar navbar-expand-lg navbar-user rounded-3">
            <div class="container-fluid">
                <span class="navbar-brand text-dark fw-bold">Prisoner Profile</span>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#userNavbar" aria-controls="userNavbar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="userNavbar">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item me-3">
                            <a class="nav-link" href="prisoner_notifications.php"><i class="bi bi-bell-fill text-warning me-1"></i> Messages </a>
                            </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="bi bi-question-circle me-1"></i> Help</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container-fluid">

            <p class="text-muted mb-4">View your personal information and security settings.</p>

            <div class="row">
                <div class="col-lg-12 mb-4">
                    <div class="card h-100">
                        <div class="card-header card-header-user">
                            <h5 class="mb-0">Personal Information</h5>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($personal_info_message)): ?>
                            <div class="alert alert-<?php echo $personal_info_message_type; ?> alert-dismissible fade show" role="alert">
                                <?php echo $personal_info_message; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                            <form method="POST" action="">
                                <input type="hidden" name="update_personal_info" value="1">
                                <div class="mb-3">
                                    <label for="fullName" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="fullName" value="<?php echo htmlspecialchars($user_data['fullName'] ?? ''); ?>" readonly>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="role" class="form-label">Role</label>
                                    <input type="text" class="form-control" id="role" value="<?php echo htmlspecialchars($user_data['role'] ?? ''); ?>" readonly>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user_data['email'] ?? ''); ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($user_data['phoneNumber'] ?? ''); ?>" readonly>
                                </div>
                                <div class="text-end">
                                  <!--  <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i> Save Changes</button> -->
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header card-header-admin">
                    <h5 class="mb-0">Your Roles & Permissions</h5>
                </div>
                <div class="card-body">
                    <p><strong>Assigned Roles:</strong> <span class="badge bg-primary">Prisoner</span></p>
                    <p><strong>Effective Permissions:</strong></p>
                    <ul>
                        <li>Recieve Counselling Schedule</li>
                        <li>Attend Counselling Sessions</li>
                        <li>Always keep to the prison rules to avoid extension of punishment</li>
                    </ul>
                    <small class="text-muted">
                        For detailed permission breakdown, please visit the <a href="#" class="text-primary">Permissions & Roles</a> page.
                    </small>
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