<?php
// user_staff_management.php - Staff Management Page for PrisonGuard Pro
// This file displays the staff list and handles adding new staff.

require_once 'config.php'; // Use the new config.php
//require_once 'auth.php';    // Use the new auth.php
//requireLogin(); // Ensure user is logged in

$message = '';
$message_type = ''; // 'success' or 'danger'

// Handle Add New Staff
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_staff'])) {
    $staff_unique_id = trim($_POST['staff_unique_id'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');
    $role = trim($_POST['role'] ?? '');
    $shift = trim($_POST['shift'] ?? '');
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $phone_number = trim($_POST['phone_number'] ?? '');
    $status = $_POST['status'] ?? 'Active';

    if (empty($staff_unique_id) || empty($full_name) || empty($role)) {
        $message = "Staff ID, Full Name, and Role are required.";
        $message_type = 'danger';
    } else {
        // Check for duplicate staff_unique_id
        $stmt_check = $mysqli->prepare("SELECT staff_id FROM staff WHERE staff_unique_id = ?"); // Use $mysqli
        $stmt_check->bind_param("s", $staff_unique_id);
        $stmt_check->execute();
        $stmt_check->store_result();
        if ($stmt_check->num_rows > 0) {
            $message = "A staff member with this unique ID already exists.";
            $message_type = 'danger';
        } else {
            $stmt = $mysqli->prepare("INSERT INTO staff (staff_unique_id, full_name, role, shift, email, phone_number, status) VALUES (?, ?, ?, ?, ?, ?, ?)"); // Use $mysqli
            $stmt->bind_param("sssssss", $staff_unique_id, $full_name, $role, $shift, $email, $phone_number, $status);

            if ($stmt->execute()) {
                $message = "Staff member added successfully!";
                $message_type = 'success';
                // Clear form fields
                $_POST = array();
            } else {
                $message = "Error adding staff: " . $stmt->error;
                $message_type = 'danger';
            }
            $stmt->close();
        }
        $stmt_check->close();
    }
}

// Fetch staff data with search and pagination
$search_query = trim($_GET['search'] ?? '');
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10; // Number of records per page
$offset = ($page - 1) * $limit;

$sql_count = "SELECT COUNT(*) AS total FROM staff";
$sql_fetch = "SELECT * FROM staff";
$params = [];
$param_types = '';

if (!empty($search_query)) {
    $sql_count .= " WHERE full_name LIKE ? OR staff_unique_id LIKE ? OR role LIKE ?";
    $sql_fetch .= " WHERE full_name LIKE ? OR staff_unique_id LIKE ? OR role LIKE ?";
    $search_param = '%' . $search_query . '%';
    $params = [$search_param, $search_param, $search_param];
    $param_types = 'sss';
}

$sql_fetch .= " ORDER BY full_name LIMIT ? OFFSET ?";
$params[] = $limit;
$params[] = $offset;
$param_types .= 'ii';

// Get total records for pagination
$stmt_count = $mysqli->prepare($sql_count); // Use $mysqli
if (!empty($search_query)) {
    $stmt_count->bind_param('sss', $search_param, $search_param, $search_param);
}
$stmt_count->execute();
$total_records = $stmt_count->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_records / $limit);
$stmt_count->close();

// Fetch staff data
$staff_members = [];
$stmt_fetch = $mysqli->prepare($sql_fetch); // Use $mysqli
if ($stmt_fetch) {
    if (!empty($params)) {
        $stmt_fetch->bind_param($param_types, ...$params);
    }
    $stmt_fetch->execute();
    $result = $stmt_fetch->get_result();
    while ($row = $result->fetch_assoc()) {
        $staff_members[] = $row;
    }
    $stmt_fetch->close();
} else {
    $message = "Error fetching staff data: " . $mysqli->error;
    $message_type = 'danger';
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Management - PrisonGuard Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        /* --- COMMON STYLES --- */
        body {
            display: flex;
            min-height: 100vh;
            background-color: #f0f2f5; /* Light grey background */
            font-family: sans-serif;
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
        #content-user { /* Renamed from #content to avoid conflict and match original HTML */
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

        /* Specific overrides/enhancements for this page's original HTML */
        #sidebar-user { /* This ID was in the original HTML, but #sidebar is used in CSS */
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
        #sidebar-user .nav-link {
            color: rgba(255, 255, 255, 0.75);
            padding: 12px 25px;
            display: flex;
            align-items: center;
        }
        #sidebar-user .nav-link:hover, #sidebar-user .nav-link.active {
            color: white;
            background-color: #007bff; /* Bootstrap primary color for user theme */
            border-radius: 0;
        }
        #sidebar-user .sidebar-heading {
            font-size: 1.4rem;
            padding: 0 25px 25px;
            color: white;
            font-weight: bold;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }
        #content-user {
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
        /* Style for the add staff modal */
        .modal-body .form-label {
            font-weight: 500;
        }
        .modal-body .form-control {
            margin-bottom: 15px;
        }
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
                <a href="user_staff_management.php" class="nav-link active">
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
                <a href="user_profile.php" class="nav-link">
                    <i class="bi bi-person-circle me-2"></i> My Profile
                </a>
            </li>
        </ul>
        <hr class="mx-3 my-2" style="border-color: rgba(255,255,255,0.2);">
        <div class="dropdown mx-3 mb-3">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="https://via.placeholder.com/32x32?text=U" alt="profile image" width="32" height="32" class="rounded-circle me-2">
                <strong><?php echo htmlspecialchars($_SESSION['full_name'] ?? 'User'); ?></strong>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark text-small shadow">
                <li><a class="dropdown-item" href="user_profile.php">Profile</a></li>
                <li><a class="dropdown-item" href="pgp_logout.php">Sign out</a></li>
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
                            <a class="nav-link" href="#"><i class="bi bi-bell-fill text-warning me-1"></i> Notifications (<span class="badge bg-danger rounded-pill">0</span>)</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="bi bi-question-circle me-1"></i> Help</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container-fluid">
            <h1 class="mb-4 text-dark">Staff Management</h1>

            <p class="text-muted mb-4">View and manage staff profiles, assign shifts, and review departmental performance.</p>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card mb-4">
                <div class="card-header card-header-user d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">My Department Staff</h5>
                    <div class="d-flex">
                        <form method="GET" action="user_staff_management.php" class="d-flex me-2">
                            <input type="text" class="form-control form-control-sm me-2" placeholder="Search staff..." name="search" value="<?php echo htmlspecialchars($search_query); ?>">
                            <button class="btn btn-sm btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
                        </form>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addStaffModal"><i class="bi bi-person-plus-fill me-2"></i> Add New Staff</button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Staff ID</th>
                                    <th>Name</th>
                                    <th>Role</th>
                                    <th>Shift</th>
                                    <th>Contact</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($staff_members)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">No staff members found.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($staff_members as $staff): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($staff['staff_unique_id']); ?></td>
                                            <td><?php echo htmlspecialchars($staff['full_name']); ?></td>
                                            <td><?php echo htmlspecialchars($staff['role']); ?></td>
                                            <td><?php echo htmlspecialchars($staff['shift'] ?: 'N/A'); ?></td>
                                            <td><?php echo htmlspecialchars($staff['email'] ?: 'N/A'); ?></td>
                                            <td><span class="badge bg-<?php echo ($staff['status'] == 'Active' ? 'success' : ($staff['status'] == 'On Leave' ? 'warning' : 'danger')); ?>"><?php echo htmlspecialchars($staff['status']); ?></span></td>
                                            <td>
                                                <button class="btn btn-sm btn-info me-1"><i class="bi bi-eye"></i> View</button>
                                                <button class="btn btn-sm btn-secondary"><i class="bi bi-calendar"></i> Assign Shift</button>
                                                
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <nav aria-label="Page navigation example">
                        <ul class="pagination justify-content-center mt-3">
                            <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search_query); ?>" tabindex="-1" aria-disabled="true">Previous</a>
                            </li>
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search_query); ?>"><?php echo $i; ?></a>
                                </li>
                            <?php endfor; ?>
                            <li class="page-item <?php echo ($page >= $total_pages) ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search_query); ?>">Next</a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>

            <div class="card">
                <div class="card-header card-header-user">
                    <h5 class="mb-0">Staff Performance Overview (Departmental)</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <h2 class="display-4 text-primary">95%</h2>
                            <p class="text-muted">Average Attendance</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <h2 class="display-4 text-success">12</h2>
                            <p class="text-muted">Incidents Reported (Last Month)</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <h2 class="display-4 text-info">3</h2>
                            <p class="text-muted">Staff on Leave Today</p>
                        </div>
                    </div>
                    <div class="text-end mt-3">
                        <button class="btn btn-outline-primary"><i class="bi bi-file-earmark-bar-graph me-2"></i> View Performance Reports</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Staff Modal -->
    <div class="modal fade" id="addStaffModal" tabindex="-1" aria-labelledby="addStaffModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addStaffModalLabel">Add New Staff Member</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="user_staff_management.php" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="add_staff" value="1">
                        <div class="mb-3">
                            <label for="staff_unique_id" class="form-label">Staff Unique ID</label>
                            <input type="text" class="form-control" id="staff_unique_id" name="staff_unique_id" required>
                        </div>
                        <div class="mb-3">
                            <label for="full_name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="full_name" name="full_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                            <input type="text" class="form-control" id="role" name="role" required>
                        </div>
                        <div class="mb-3">
                            <label for="shift" class="form-label">Shift</label>
                            <input type="text" class="form-control" id="shift" name="shift" placeholder="e.g., Morning (08:00 - 16:00)">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email">
                        </div>
                        <div class="mb-3">
                            <label for="phone_number" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="phone_number" name="phone_number">
                        </div>
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="Active">Active</option>
                                <option value="On Leave">On Leave</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Add Staff</button>
                    </div>
                </form>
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
