<?php
// success.php
session_start(); // Start the session to access flash messages
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Success - PrisonGuard Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #007bff, #0056b3);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: white;
            text-align: center;
        }
        .success-container {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            max-width: 600px;
            color: #333;
        }
        .success-container h2 {
            color: #28a745; /* Green for success */
            margin-bottom: 20px;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            padding: 10px 20px;
            font-size: 1.1rem;
            margin-top: 20px;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="success-container">
        <h2><i class="bi bi-check-circle-fill me-2"></i> Registration Successful!</h2>
        <p>Your account has been created. You can now log in to PrisonGuard Pro.</p>
        <?php
        // Display flash message if set
        if (isset($_SESSION['flash_message'])) {
            $msg_type = $_SESSION['flash_message']['type'];
            $msg_text = $_SESSION['flash_message']['message'];
            echo '<div class="alert alert-' . $msg_type . ' mt-3" role="alert">' . $msg_text . '</div>';
            unset($_SESSION['flash_message']); // Clear the message after displaying
        }
        ?>
        <a href="login.php" class="btn btn-primary">Go to Login Page</a>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>