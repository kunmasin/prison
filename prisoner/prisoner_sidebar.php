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
        a{
            text-decoration: none;
            color: black;
        }
    </style>
</head>
<body>

    <div id="sidebar" class="d-flex flex-column">
        <h3 class="sidebar-heading">Prisoner Panel</h3>
        <hr class="mx-3 my-2" style="border-color: rgba(255,255,255,0.2);">
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="prisoner_dashboard.php" class="nav-link active" aria-current="page">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="prisoner_counsellings.php" class="nav-link">
                    <i class="bi bi-people me-2"></i> Counselling
                </a>
            </li>

            <li>
                <a href="prisoner_prison_rules.php" class="nav-link">
                    <i class="bi bi-people me-2"></i> View Prison Rules
                </a>
            </li>
            <li>
                <a href="prisoner_profile.php" class="nav-link">
                    <i class="bi bi-person-circle me-3"></i> Profile
                </a>
            </li>
            <li>
                <hr class="dropdown-divider"></li>
            <li>
                <a href="../logout.php" class="nav-link">
                   <i class="bi bi-box-arrow-right me-3"></i> Sign out
                </a>
            </li>
        </ul>
        <hr class="mx-3 my-2" style="border-color: rgba(255,255,255,0.2);">
        <div class="dropdown mx-3 mb-3">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="../prisoner_image.png" alt="user" width="32" height="32" class="rounded-circle me-2">
                <strong><?php echo $current_username; ?></strong>
            </a>
            
        </div>
    </div>