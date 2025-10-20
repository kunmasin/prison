<?php
// pgp_unauthorized.php - Unauthorized Access Page for PrisonGuard Pro
// Displays a message when a user tries to access a page without proper permissions.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unauthorized Access - PrisonGuard Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            font-family: sans-serif;
        }
        .alert-container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
            text-align: center;
        }
        .alert-container h2 {
            color: #dc3545; /* Red for error */
            margin-bottom: 20px;
            font-weight: bold;
        }
        .alert-container p {
            color: #6c757d;
            margin-bottom: 30px;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="alert-container">
        <h2><i class="bi bi-exclamation-triangle-fill me-2"></i>Access Denied</h2>
        <p>You do not have the necessary permissions to view this page.</p>
        <a href="pgp_login.php" class="btn btn-primary">Go to Login</a>
    </div>
</body>
</html>
