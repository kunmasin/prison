<?php
// register.php
session_start(); // Start the session for flash messages

require_once 'config.php'; // Include database connection

$fullName = $username = $email = $admin_unique_id = $passwords = $phoneNumber = $confirm_passwords = $role = "";
$fullName_err = $username_err = $email_err = $admin_unique_id_err = $passwords_err = $phoneNumber_err = $confirm_passwords_err = "";

// Processing form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {


     // Validate Fullname
    if (empty(trim($_POST["fullName"]))) {
        $fullName_err = "Please enter a fullName.";
    } else {
        // Prepare a select statement
        $sql = "SELECT admin_id FROM head_of_prison WHERE fullName = ?";
        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param("s", $param_fullName);
            $param_fullName = trim($_POST["fullName"]);
            if ($stmt->execute()) {
                $stmt->store_result();
                if ($stmt->num_rows == 1) {
                    $fullName_err = "This FullName is already taken.";
                } else {
                    $fullName = trim($_POST["fullName"]);
                }
            } else {
                echo "Oops! Something went wrong. Please try again later.";
            }
            $stmt->close();
        }
    }

    // Validate username
    if (empty(trim($_POST["username"]))) {
        $username_err = "Please enter a username.";
    } else {
        // Prepare a select statement
        $sql = "SELECT admin_id FROM head_of_prison WHERE username = ?";
        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param("s", $param_username);
            $param_username = trim($_POST["username"]);
            if ($stmt->execute()) {
                $stmt->store_result();
                if ($stmt->num_rows == 1) {
                    $username_err = "This username is already taken.";
                } else {
                    $username = trim($_POST["username"]);
                }
            } else {
                echo "Oops! Something went wrong. Please try again later.";
            }
            $stmt->close();
        }
    }

    // Validate email
    if (empty(trim($_POST["email"]))) {
        $email_err = "Please enter an email.";
    } elseif (!filter_var(trim($_POST["email"]), FILTER_VALIDATE_EMAIL)) {
        $email_err = "Invalid email format.";
    } else {
        $sql = "SELECT admin_id FROM head_of_prison WHERE email = ?";
        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param("s", $param_email);
            $param_email = trim($_POST["email"]);
            if ($stmt->execute()) {
                $stmt->store_result();
                if ($stmt->num_rows == 1) {
                    $email_err = "This email is already registered.";
                } else {
                    $email = trim($_POST["email"]);
                }
            } else {
                echo "Oops! Something went wrong. Please try again later.";
            }
            $stmt->close();
        }
    }

    // Validate ADD ID
    if (empty(trim($_POST["admin_unique_id"]))) {
        $admin_unique_id_err = "Please enter a ADM ID.";
    } else {
        $sql = "SELECT admin_id FROM head_of_prison WHERE admin_unique_id = ?";
        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param("s", $param_admin_unique_id);
            $param_admin_unique_id = trim($_POST["admin_unique_id"]);
            if ($stmt->execute()) {
                $stmt->store_result();
                if ($stmt->num_rows == 1) {
                    $admin_unique_id_err = "This ADM ID is already registered.";
                } else {
                    $admin_unique_id = trim($_POST["admin_unique_id"]);
                }
            } else {
                echo "Oops! Something went wrong. Please try again later.";
            }
            $stmt->close();
        }
    }


    // Validate ADD ID
    if (empty(trim($_POST["phoneNumber"]))) {
        $admin_unique_id_err = "Please enter a Phone Number.";
    } else {
        $sql = "SELECT admin_id FROM head_of_prison WHERE phoneNumber = ?";
        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param("s", $param_phoneNumber);
            $param_phoneNumber = trim($_POST["phoneNumber"]);
            if ($stmt->execute()) {
                $stmt->store_result();
                if ($stmt->num_rows == 1) {
                    $phoneNumber_err = "This phone Number is already registered.";
                } else {
                    $phoneNumber = trim($_POST["phoneNumber"]);
                }
            } else {
                echo "Oops! Something went wrong. Please try again later.";
            }
            $stmt->close();
        }
    }

    // Validate password
    if (empty(trim($_POST["passwords"]))) {
        $passwords_err = "Please enter a password.";
    } elseif (strlen(trim($_POST["passwords"])) < 6) {
        $passwords_err = "Passwords must have at least 6 characters.";
    } else {
        $passwords = trim($_POST["passwords"]);
    }

    // Validate confirm password
    if (empty(trim($_POST["confirm_passwords"]))) {
        $confirm_passwords_err = "Please confirm password.";
    } else {
        $confirm_passwords = trim($_POST["confirm_passwords"]);
        if (empty($passwords_err) && ($passwords != $confirm_passwords)) {
            $confirm_passwords_err = "Passwords did not match.";
        }
    }

    // Get optional role

     // Validate username
    if (empty(trim($_POST["role"]))) {
        $role_err = "Please enter a role.";
    } else {
        // Prepare a select statement
        $sql = "SELECT admin_id FROM head_of_prison WHERE role = ?";
        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param("s", $param_role);
            $param_role = trim($_POST["role"]);
            if ($stmt->execute()) {
                $stmt->store_result();
                if ($stmt->num_rows == 1) {
                    $role_err = "This role is already taken.";
                } else {
                    $role = trim($_POST["role"]);
                }
            } else {
                echo "Oops! Something went wrong. Please try again later.";
            }
            $stmt->close();
        }
    }


    // Check input errors before inserting in database
    if (empty($fullName_err) && empty($username_err) && empty($email_err) && empty($admin_unique_id_err) && empty($passwords_err) && empty($confirm_passwords_err)) {

        // Prepare an insert statement
        $sql = "INSERT INTO head_of_prison (fullName, username, email, admin_unique_id, phoneNumber, passwords, role) VALUES (?, ?, ?, ?, ?, ?,?)";

        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param("sssssss", $param_fullName, $param_username, $param_email, $param_admin_unique_id, $param_phoneNumber, $param_passwords, $param_role);

            // Set parameters
            $param_fullName = $fullName;
            $param_username = $username;
            $param_email = $email;
            $param_admin_unique_id = $admin_unique_id;
            $param_phoneNumber = $phoneNumber;
            $param_passwords = password_hash($passwords, PASSWORD_DEFAULT); // Creates a password hash
            $param_role = $role;

            // Attempt to execute the prepared statement
            if ($stmt->execute()) {
                $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Registration successful! You can now log in.'];
                header("location: success.php"); // Redirect to success page
                exit();
            } else {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Something went wrong. Please try again later.'];
            }

            // Close statement
            $stmt->close();
        }
    }

    // If there were errors, store them in session for display
    if (!empty ($fullName_err) || !empty($username_err) || !empty($email_err) || !empty($admin_unique_id_err) || !empty($phoneNumber_err) || !empty($passwords_err) || !empty($confirm_passwords_err)) {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Please correct the errors below.'];
        // Store individual errors
        $_SESSION['username_err'] = $username_err;
        $_SESSION['email_err'] = $email_err;
        $_SESSION['admin_unique_id_err'] = $admin_Unique_id_err;
        $_SESSION['phoneNumber_err'] = $phoneNumber_err;
        $_SESSION['passwords_err'] = $passwords_err;
        $_SESSION['confirm_passwords_err'] = $confirm_passwords_err;
    }
}

// Close connection
$mysqli->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Crime-Prisoner Counselling System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(rgba(10, 30, 50,0.9), rgba(31, 7, 127, 0.2)), url("images/jail.jpg");
            background-size: 100% 100vh;
            background-repeat: no-repeat;            
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .register-container {
            background: linear-gradient(rgba(10, 30, 50,0.9), rgba(31, 7, 127, 0.2));
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 700px;
            text-align: center;
            color: white;
        }
        .register-container h2 {
            margin-bottom: 25px;
            color: white;
            font-weight: bold;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.25);
            border-color: #007bff;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            padding: 10px 20px;
            font-size: 1.1rem;
            width: 100%;
            margin-top: 15px;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }
        .form-text a {
            color: #007bff;
            text-decoration: none;
        }
        .form-text a:hover {
            text-decoration: underline;
        }
        .invalid-feedback {
            display: block; /* Make validation messages always visible if present */
        }
    </style>
</head>
<body>
    <div class="register-container">
        <h4>Register for Crime-Prisoner Counselling System</h4>

        <?php
        // Display flash message if set
        if (isset($_SESSION['flash_message'])) {
            $msg_type = $_SESSION['flash_message']['type'];
            $msg_text = $_SESSION['flash_message']['message'];
            echo '<div class="alert alert-' . $msg_type . ' alert-dismissible fade show" role="alert">' . $msg_text . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
            unset($_SESSION['flash_message']); // Clear the message after displaying
        }
        ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
        
        <div class="mb-2 text-start">
                <label for="Full Name" class="form-label">Full Name</label>
                <input type="text" class="form-control <?php echo (!empty($_SESSION['fullName_err'])) ? 'is-invalid' : ''; ?>" id="fullName" name="fullName" value="<?php echo htmlspecialchars($fullName); ?>" required>
                <div class="invalid-feedback">
                    <?php echo $_SESSION['fullName_err'] ?? ''; unset($_SESSION['fullName_err']); ?>
                </div>
        </div>

        <div class="mb-2 text-start">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control <?php echo (!empty($_SESSION['username_err'])) ? 'is-invalid' : ''; ?>" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" required>
                <div class="invalid-feedback">
                    <?php echo $_SESSION['username_err'] ?? ''; unset($_SESSION['username_err']); ?>
                </div>
            </div>
            <div class="mb-2 text-start">
                <label for="email" class="form-label">Email address</label>
                <input type="email" class="form-control <?php echo (!empty($_SESSION['email_err'])) ? 'is-invalid' : ''; ?>" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                <div class="invalid-feedback">
                    <?php echo $_SESSION['email_err'] ?? ''; unset($_SESSION['email_err']); ?>
                </div>
            </div>
            <div class="mb-2 text-start">
                <label for="AdminUniqueId" class="form-label">Admin Unique ID</label>
                <input type="text" class="form-control <?php echo (!empty($_SESSION['admin_unique_id_err'])) ? 'is-invalid' : ''; ?>" id="admin_unique_id" name="admin_unique_id" value="<?php echo htmlspecialchars($admin_unique_id); ?>" required>
                <div class="invalid-feedback">
                    <?php echo $_SESSION['admin_unique_id_err'] ?? ''; unset($_SESSION['admin_unique_id_err']); ?>
                </div>
            </div>

            <div class="mb-2 text-start">
                <label for="phoneNumber" class="form-label">Phone Number</label>
                <input type="text" class="form-control <?php echo (!empty($_SESSION['phoneNumber_err'])) ? 'is-invalid' : ''; ?>" id="phoneNumber" name="phoneNumber" value="<?php echo htmlspecialchars($phoneNumber); ?>" required>
                <div class="invalid-feedback">
                    <?php echo $_SESSION['phoneNumber_err'] ?? ''; unset($_SESSION['phoneNumber_err']); ?>
                </div>
            </div>

            <div class="mb-2 text-start">
                <label for="passwords" class="form-label">Password</label>
                <input type="passwords" class="form-control <?php echo (!empty($_SESSION['passwords_err'])) ? 'is-invalid' : ''; ?>" id="passwords" name="passwords" required>
                <div class="invalid-feedback">
                    <?php echo $_SESSION['passwords_err'] ?? ''; unset($_SESSION['passwords_err']); ?>
                </div>
            </div>
            <div class="mb-2 text-start">
                <label for="confirmPassword" class="form-label">Confirm Password</label>
                <input type="passwords" class="form-control <?php echo (!empty($_SESSION['confirm_passwords_err'])) ? 'is-invalid' : ''; ?>" id="confirmPasswords" name="confirm_passwords" required>
                <div class="invalid-feedback">
                    <?php echo $_SESSION['confirm_passwords_err'] ?? ''; unset($_SESSION['confirm_passwords_err']); ?>
                </div>
            </div>
            <div class="mb-2 text-start">
                <label for="role" class="form-label">Role</label>
                <select class="form-select" id="role" name="role">
                    <option value="Admin" <?php echo ($role == 'Admin') ? 'selected' : ''; ?>>Administrator</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">Register</button>
            <div class="mt-2 form-text text-white">
                Already have an account? <a href="login.php">Login here</a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>