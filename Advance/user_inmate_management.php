<?php
// user_inmate_management.php
session_start();

// Check if the user is logged in, if not then redirect to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}

// Include database connection
require_once 'config.php';

// Get current user's details from session for sidebar and greeting
$current_username = htmlspecialchars($_SESSION["username"]);
$current_user_role = htmlspecialchars($_SESSION["role"]);

// Initialize variables for flash messages
$flash_message = null;
if (isset($_SESSION['flash_message'])) {
    $flash_message = $_SESSION['flash_message'];
    unset($_SESSION['flash_message']); // Clear the message after displaying
}

// --- Add New Inmate Logic ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_inmate'])) {
    $inmate_id_code = trim($_POST['inmate_id_code']);
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $cell_block = trim($_POST['cell_block']);
    $category = trim($_POST['category']);
    $status = trim($_POST['status']);
    $next_court_date = !empty(trim($_POST['next_court_date'])) ? trim($_POST['next_court_date']) : null;
    $release_date = !empty(trim($_POST['release_date'])) ? trim($_POST['release_date']) : null;
    $remarks = trim($_POST['remarks']);

    // Basic Validation
    if (empty($inmate_id_code) || empty($first_name) || empty($last_name) || empty($cell_block) || empty($category) || empty($status)) {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Please fill in all required fields for the new inmate.'];
        header("Location: user_inmate_management.php"); // Redirect to self to show message
        exit();
    }

    // Check if inmate_id_code already exists
    $sql_check = "SELECT id FROM inmates_records WHERE inmate_id_code = ?";
    if ($stmt_check = $mysqli->prepare($sql_check)) {
        $stmt_check->bind_param("s", $inmate_id_code);
        $stmt_check->execute();
        $stmt_check->store_result();
        if ($stmt_check->num_rows > 0) {
            $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Inmate ID Code already exists. Please use a unique ID.'];
            header("Location: user_inmate_management.php");
            exit();
        }
        $stmt_check->close();
    }

    // Prepare an insert statement
    $sql_insert = "INSERT INTO inmates_records (inmate_id_code, first_name, last_name, cell_block, category, status, next_court_date, release_date, remarks) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    if ($stmt = $mysqli->prepare($sql_insert)) {
        $stmt->bind_param("sssssssss", $inmate_id_code, $first_name, $last_name, $cell_block, $category, $status, $next_court_date, $release_date, $remarks);

        if ($stmt->execute()) {
            $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'New inmate added successfully!'];
        } else {
            $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Error adding inmate: ' . $stmt->error];
        }
        $stmt->close();
    } else {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Database prepare error: ' . $mysqli->error];
    }
    header("Location: user_inmate_management.php"); // Redirect to self to show message and prevent form re-submission
    exit();
}


// --- Fetch Inmate Data for Display and Pagination ---
$inmates = [];
$total_inmates = 0;
$inmates_per_page = 10; // Number of inmates to display per page
$current_page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($current_page - 1) * $inmates_per_page;

$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';
$where_clause = '';
$param_types = '';
$param_values = [];

if (!empty($search_query)) {
    $where_clause = " WHERE inmate_id_code LIKE ? OR first_name LIKE ? OR last_name LIKE ?";
    $param_types = "sss";
    $param_values = ["%$search_query%", "%$search_query%", "%$search_query%"];
}

// Get total number of inmates (for pagination)
$sql_count = "SELECT COUNT(*) FROM inmates_records" . $where_clause;
if ($stmt_count = $mysqli->prepare($sql_count)) {
    if (!empty($param_values)) {
        $stmt_count->bind_param($param_types, ...$param_values);
    }
    $stmt_count->execute();
    $stmt_count->bind_result($total_inmates);
    $stmt_count->fetch();
    $stmt_count->close();
}

$total_pages = ceil($total_inmates / $inmates_per_page);

// Fetch inmates for the current page
$sql_fetch = "SELECT inmate_id_code, first_name, last_name, cell_block, category, status, next_court_date, release_date FROM inmates_records" . $where_clause . " ORDER BY admission_date DESC LIMIT ?, ?";
if ($stmt_fetch = $mysqli->prepare($sql_fetch)) {
    if (!empty($param_values)) {
        // CORRECTED LINE: Merge all parameters into one array before unpacking
        $params_to_bind = array_merge($param_values, [$offset, $inmates_per_page]);
        $stmt_fetch->bind_param($param_types . "ii", ...$params_to_bind);
    } else {
        // This line was already correct as it's not mixing unpacking with positional args
        $stmt_fetch->bind_param("ii", $offset, $inmates_per_page);
    }

    $stmt_fetch->execute();
    $result = $stmt_fetch->get_result();

    while ($row = $result->fetch_assoc()) {
        $inmates[] = $row;
    }
    $stmt_fetch->close();
}

$mysqli->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inmate Management - PrisonGuard Pro</title>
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
        /* Specific styles for this page if needed */
        #content-user {
            flex-grow: 1;
            padding: 30px;
            background-color: #ffffff;
        }
        .card-header-user {
            background-color: #e9ecef;
            border-bottom: 1px solid #dee2e6;
            font-weight: bold;
        }
        .table img {
            border-radius: 50%;
            margin-right: 10px;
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
                <a href="user_inmate_management.php" class="nav-link active">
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
        </ul>
        <hr class="mx-3 my-2" style="border-color: rgba(255,255,255,0.2);">
        <div class="dropdown mx-3 mb-3">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="https://via.placeholder.com/32x32?text=<?php echo substr($current_username, 0, 1); ?>" alt="user" width="32" height="32" class="rounded-circle me-2">
                <strong><?php echo $current_username; ?></strong>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark text-small shadow">
                <li><a class="dropdown-item" href="user_profile.php">Profile</a></li>
                <li><a class="dropdown-item" href="user_settings.php">Settings</a></li>
                <li><hr class="dropdown-divider"></li>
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
                            <a class="nav-link" href="user_alerts_notifications.php"><i class="bi bi-bell-fill text-warning me-1"></i> Notifications (5)</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="bi bi-question-circle me-1"></i> Help</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container-fluid">
            <h1 class="mb-4 text-dark">Inmate Management</h1>

            <?php if ($flash_message): ?>
                <div class="alert alert-<?php echo $flash_message['type']; ?> alert-dismissible fade show" role="alert">
                    <?php echo $flash_message['message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card mb-4">
                <div class="card-header card-header-user d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Current Inmates (Total: <?php echo $total_inmates; ?>)</h5>
                    <div class="d-flex">
                        <form class="d-flex me-2" method="GET" action="user_inmate_management.php">
                            <input type="text" class="form-control form-control-sm" placeholder="Search inmates..." name="search" value="<?php echo htmlspecialchars($search_query); ?>">
                            <button type="submit" class="btn btn-sm btn-outline-secondary ms-2"><i class="bi bi-search"></i></button>
                            <?php if (!empty($search_query)): ?>
                                <a href="user_inmate_management.php" class="btn btn-sm btn-outline-secondary ms-1">Clear</a>
                            <?php endif; ?>
                        </form>
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addInmateModal"><i class="bi bi-person-plus-fill me-2"></i> Add New Inmate</button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Cell Block</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                    <th>Next Court Date</th>
                                    <th>Release Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($inmates) > 0): ?>
                                    <?php foreach ($inmates as $inmate): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($inmate['inmate_id_code']); ?></td>
                                            <td><?php echo htmlspecialchars($inmate['first_name'] . ' ' . $inmate['last_name']); ?></td>
                                            <td><?php echo htmlspecialchars($inmate['cell_block']); ?></td>
                                            <td><?php echo htmlspecialchars($inmate['category']); ?></td>
                                            <td>
                                                <?php
                                                $status_class = '';
                                                switch ($inmate['status']) {
                                                    case 'Active': $status_class = 'bg-success'; break;
                                                    case 'Restricted': $status_class = 'bg-danger'; break;
                                                    case 'Under Observation': $status_class = 'bg-warning'; break;
                                                    case 'Transferred': $status_class = 'bg-info'; break;
                                                    case 'Released': $status_class = 'bg-primary'; break;
                                                    default: $status_class = 'bg-secondary'; break;
                                                }
                                                ?>
                                                <span class="badge <?php echo $status_class; ?>"><?php echo htmlspecialchars($inmate['status']); ?></span>
                                            </td>
                                            <td><?php echo $inmate['next_court_date'] ? htmlspecialchars(date('Y-m-d', strtotime($inmate['next_court_date']))) : 'N/A'; ?></td>
                                            <td><?php echo $inmate['release_date'] ? htmlspecialchars(date('Y-m-d', strtotime($inmate['release_date']))) : 'N/A'; ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-info me-1" title="View Details" data-bs-toggle="modal" data-bs-target="#viewInmateModal" data-inmate='<?php echo json_encode($inmate); ?>'><i class="bi bi-eye"></i> View</button>
                                                <button class="btn btn-sm btn-secondary me-1" title="Transfer Inmate"><i class="bi bi-door-open"></i> Transfer</button>
                                                <button class="btn btn-sm btn-warning" title="Edit Inmate"><i class="bi bi-pencil"></i> Edit</button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center">No inmates found.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php if ($total_pages > 1): ?>
                        <nav aria-label="Page navigation example">
                            <ul class="pagination justify-content-center mt-3">
                                <li class="page-item <?php echo ($current_page <= 1) ? 'disabled' : ''; ?>">
                                    <a class="page-link" href="user_inmate_management.php?page=<?php echo $current_page - 1; ?><?php echo !empty($search_query) ? '&search=' . urlencode($search_query) : ''; ?>" tabindex="-1" aria-disabled="true">Previous</a>
                                </li>
                                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                    <li class="page-item <?php echo ($i == $current_page) ? 'active' : ''; ?>">
                                        <a class="page-link" href="user_inmate_management.php?page=<?php echo $i; ?><?php echo !empty($search_query) ? '&search=' . urlencode($search_query) : ''; ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php endfor; ?>
                                <li class="page-item <?php echo ($current_page >= $total_pages) ? 'disabled' : ''; ?>">
                                    <a class="page-link" href="user_inmate_management.php?page=<?php echo $current_page + 1; ?><?php echo !empty($search_query) ? '&search=' . urlencode($search_query) : ''; ?>">Next</a>
                                </li>
                            </ul>
                        </nav>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card">
                <div class="card-header card-header-user">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <button class="btn btn-outline-primary w-100 mb-2"><i class="bi bi-search me-2"></i> Detailed Search</button>
                        </div>
                        <div class="col-md-4">
                            <button class="btn btn-outline-success w-100 mb-2"><i class="bi bi-clock-history me-2"></i> View Recent Activities</button>
                        </div>
                        <div class="col-md-4">
                            <button class="btn btn-outline-warning w-100 mb-2"><i class="bi bi-exclamation-triangle me-2"></i> Report Anomaly</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addInmateModal" tabindex="-1" aria-labelledby="addInmateModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="user_inmate_management.php" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addInmateModalLabel">Add New Inmate</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="inmate_id_code" class="form-label">Inmate ID Code</label>
                                <input type="text" class="form-control" id="inmate_id_code" name="inmate_id_code" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="first_name" class="form-label">First Name</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="last_name" class="form-label">Last Name</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="cell_block" class="form-label">Cell Block</label>
                                <input type="text" class="form-control" id="cell_block" name="cell_block" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="category" class="form-label">Category</label>
                                <select class="form-select" id="category" name="category" required>
                                    <option value="">Select Category</option>
                                    <option value="Minimum Security">Minimum Security</option>
                                    <option value="Medium Security">Medium Security</option>
                                    <option value="Maximum Security">Maximum Security</option>
                                    <option value="Medical Care">Medical Care</option>
                                    <option value="Isolation">Isolation</option>
                                    <option value="Juvenile">Juvenile</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="">Select Status</option>
                                    <option value="Active">Active</option>
                                    <option value="Restricted">Restricted</option>
                                    <option value="Under Observation">Under Observation</option>
                                    <option value="Transferred">Transferred</option>
                                    <option value="Released">Released</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="next_court_date" class="form-label">Next Court Date (Optional)</label>
                                <input type="date" class="form-control" id="next_court_date" name="next_court_date">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="release_date" class="form-label">Release Date (Optional)</label>
                                <input type="date" class="form-control" id="release_date" name="release_date">
                            </div>
                            <div class="col-12 mb-3">
                                <label for="remarks" class="form-label">Remarks (Optional)</label>
                                <textarea class="form-control" id="remarks" name="remarks" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="add_inmate" class="btn btn-primary">Add Inmate</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="viewInmateModal" tabindex="-1" aria-labelledby="viewInmateModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewInmateModalLabel">Inmate Details: <span id="viewInmateID"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Name:</strong> <span id="viewInmateName"></span></p>
                    <p><strong>Cell Block:</strong> <span id="viewInmateCellBlock"></span></p>
                    <p><strong>Category:</strong> <span id="viewInmateCategory"></span></p>
                    <p><strong>Status:</strong> <span id="viewInmateStatus"></span></p>
                    <p><strong>Next Court Date:</strong> <span id="viewInmateCourtDate"></span></p>
                    <p><strong>Admission Date:</strong> <span id="viewInmateAdmissionDate"></span></p>
                    <p><strong>Release Date:</strong> <span id="viewInmateReleaseDate"></span></p>
                    <p><strong>Remarks:</strong> <span id="viewInmateRemarks"></span></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    <script>
        // JavaScript to populate the "View Inmate" modal
        document.addEventListener('DOMContentLoaded', function() {
            var viewInmateModal = document.getElementById('viewInmateModal');
            viewInmateModal.addEventListener('show.bs.modal', function (event) {
                // Button that triggered the modal
                var button = event.relatedTarget;
                // Extract info from data-inmate attribute
                var inmate = JSON.parse(button.getAttribute('data-inmate'));

                // Update the modal's content.
                viewInmateModal.querySelector('#viewInmateID').textContent = inmate.inmate_id_code;
                viewInmateModal.querySelector('#viewInmateName').textContent = inmate.first_name + ' ' + inmate.last_name;
                viewInmateModal.querySelector('#viewInmateCellBlock').textContent = inmate.cell_block;
                viewInmateModal.querySelector('#viewInmateCategory').textContent = inmate.category;
                viewInmateModal.querySelector('#viewInmateStatus').textContent = inmate.status;
                viewInmateModal.querySelector('#viewInmateCourtDate').textContent = inmate.next_court_date || 'N/A';
                viewInmateModal.querySelector('#viewInmateAdmissionDate').textContent = inmate.admission_date ? new Date(inmate.admission_date).toLocaleDateString() : 'N/A';
                viewInmateModal.querySelector('#viewInmateReleaseDate').textContent = inmate.release_date || 'N/A';
                viewInmateModal.querySelector('#viewInmateRemarks').textContent = inmate.remarks || 'N/A';
            });
        });
    </script>
</body>
</html>