<?php
// admin_prisoner_records.php
session_start();

// Check if the user is logged in, if not then redirect to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: ..\login.php");
    exit;
}

// Include database connection
require_once 'config.php';
$current_username = htmlspecialchars($_SESSION["username"]);
$current_user_role = htmlspecialchars($_SESSION["role"]);
$mysqli->close();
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
        
    </style>
</head>
<body>

    <?php include("prisoner_sidebar.php"); ?>


    <div id="content" class="d-flex flex-column">
        <nav class="navbar navbar-expand-lg navbar-dashboard rounded-3">
            <div class="container-fluid">
                                <span class="navbar-brand text-dark fw-bold">Prisoner View Prison Rules</span>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#dashboardNavbar" aria-controls="dashboardNavbar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="dashboardNavbar">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item me-3">
                            <a class="nav-link" href="prisoner_notifications.php"><i class="bi bi-bell-fill text-warning me-1"></i> Messages</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="bi bi-question-circle me-1"></i> Help</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
<div>

    <h2>1. General Conduct</h2>
    <ul>
        <li>Maintain respectful and orderly behavior at all times.</li>
        <li>No violence, threats, or bullying.</li>
        <li>Discrimination of any kind is not tolerated.</li>
    </ul>

    <h2>2. Obedience to Staff</h2>
    <ul>
        <li>Follow all lawful orders from prison staff.</li>
        <li>No disrespect or false statements to officers.</li>
    </ul>

    <h2>3. Personal Hygiene and Appearance</h2>
    <ul>
        <li>Maintain proper hygiene and cleanliness.</li>
        <li>Wear prison-issued uniforms appropriately.</li>
        <li>Grooming must meet prison standards.</li>
    </ul>

    <h2>4. Cell and Property</h2>
    <ul>
        <li>Keep personal cell clean and organized.</li>
        <li>Do not modify or damage prison property.</li>
        <li>Do not possess another inmate’s items.</li>
    </ul>

    <h2>5. Prohibited Items</h2>
    <ul>
        <li>No weapons, drugs, alcohol, or contraband allowed.</li>
        <li>Unauthorized medications or devices are forbidden.</li>
    </ul>

    <h2>6. Communication</h2>
    <ul>
        <li>Use only approved communication channels.</li>
        <li>No threatening or harassing messages.</li>
    </ul>

    <h2>7. Work and Programs</h2>
    <ul>
        <li>Participation in assigned work or programs is mandatory.</li>
        <li>Absenteeism without cause is a violation.</li>
    </ul>

    <h2>8. Movement and Attendance</h2>
    <ul>
        <li>Remain in designated areas unless permitted to move.</li>
        <li>Attendance at all scheduled activities is required.</li>
    </ul>

    <h2>9. Visits and Interaction</h2>
    <ul>
        <li>Follow all visitation rules.</li>
        <li>Inappropriate behavior during visits will lead to suspension of privileges.</li>
    </ul>

    <h2>10. Discipline and Consequences</h2>
    <ul>
        <li>Violations can lead to loss of privileges or disciplinary actions.</li>
        <li>Serious offenses may result in legal action or transfer to a higher-security facility.</li>
    </ul>

    <h2>11. Rights and Grievances</h2>
    <ul>
        <li>All prisoners are entitled to fair and humane treatment.</li>
        <li>Complaints may be submitted through proper channels.</li>
    </ul>

    <h2>12. Health and Safety</h2>
    <ul>
        <li>Report illness, injury, or hazards immediately.</li>
        <li>Do not fake illness or interfere with medical care.</li>
    </ul>
</div>
        
            
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>