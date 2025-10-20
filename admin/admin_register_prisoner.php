<?php
// register.php
session_start(); // Start the session for flash messages

require_once 'config.php'; // Include database connection


// Check if the user is logged in, if not then redirect to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: ..\login.php");
    exit;
}

$current_username = htmlspecialchars($_SESSION["username"]);

$fullName = $username = $email = $prisoners_id = $gender = $crime = $sentence_years = $age= $position  = $address = $passwords = $phoneNumber = $confirm_passwords = /*$role*/  "";
$fullName_err = $username_err = $email_err = $prisoner_id_err = $address_err =  /*$role_err*/ $age_err = $sentence_years_err = $crime_err =  $gender_err = $position_err = $passwords_err = $phoneNumber_err = $confirm_passwords_err = "";

// Processing form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {


     // Validate Fullname
    if (empty(trim($_POST["fullName"]))) {
        $fullName_err = "Please enter a fullName.";
    } else {
        // Prepare a select statement
        $sql = "SELECT id FROM prisoners WHERE fullName = ?";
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
        $sql = "SELECT id FROM prisoners WHERE username = ?";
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
        $sql = "SELECT id FROM prisoners WHERE email = ?";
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
    if (empty(trim($_POST["prisoners_id"]))) {
        $prisoner_id_err = "Please enter a ADM ID.";
    } else {
        $sql = "SELECT id FROM prisoners WHERE prisoners_id = ?";
        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param("s", $param_counsellor_unique_id);
            $param_counsellor_unique_id = trim($_POST["prisoners_id"]);
            if ($stmt->execute()) {
                $stmt->store_result();
                if ($stmt->num_rows == 1) {
                    $prisoner_id_err = "This ADM ID is already registered.";
                } else {
                    $prisoners_id = trim($_POST["prisoners_id"]);
                }
            } else {
                echo "Oops! Something went wrong. Please try again later.";
            }
            $stmt->close();
        }
    }


    // Validate Phone Number
    if (empty(trim($_POST["phoneNumber"]))) {
        $prisoner_id_err = "Please enter a Phone Number.";
    } else {
        $sql = "SELECT id FROM prisoners WHERE phoneNumber = ?";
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

        // Validate Gender
    if (empty(trim($_POST["gender"]))) {
        $gender_err = "Please enter a gender.";
    } else {
        $gender = trim($_POST["gender"]);
    }


        // Validate age
    if (empty(trim($_POST["age"]))) {
        $age_err = "Please enter the age.";
    } else {
        $age = trim($_POST["age"]);
    }
    // Validate sentence_years
    if (empty(trim($_POST["sentence_years"]))) {
        $sentence_years_err = "Please enter the sentence years.";
    } else {
        $sentence_years = trim($_POST["sentence_years"]);
    }
    // Validate crime
    if (empty(trim($_POST["crime"]))) {
        $crime_err = "Please enter the crime.";
    } else {
        $crime = trim($_POST["crime"]);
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
/*
    // Validate Role
    if (empty(trim($_POST["role"]))) {
        $role_err = "Please enter a role.";
    } else {
        // Prepare a select statement
        $sql = "SELECT id FROM prisoners WHERE role = ?";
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
    } */

    /* Validate Position
    if (empty(trim($_POST["position"]))) {
        $position_err = "Please enter a position.";
    } else {
        // Prepare a select statement
        $sql = "SELECT id FROM prisoners WHERE position = ?";
        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param("s", $param_position);
            $param_position = trim($_POST["position"]);
            if ($stmt->execute()) {
                $stmt->store_result();
                if ($stmt->num_rows == 1) {
                    $position_err = "This position is already taken.";
                } else {
                    $position = trim($_POST["position"]);
                }
            } else {
                echo "Oops! Something went wrong. Please try again later.";
            }
            $stmt->close();
        }
    }
        */

    // Validate Address
    if (empty(trim($_POST["address"]))) {
        $address_err = "Please enter a address.";
    } else {
        // Prepare a select statement
        $sql = "SELECT id FROM prisoners WHERE address = ?";
        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param("s", $param_address);
            $param_address = trim($_POST["address"]);
            if ($stmt->execute()) {
                $stmt->store_result();
                if ($stmt->num_rows == 1) {
                    $address_err = "This address is already taken.";
                } else {
                    $address = trim($_POST["address"]);
                }
            } else {
                echo "Oops! Something went wrong. Please try again later.";
            }
            $stmt->close();
        }
    }



    // Check input errors before inserting in database
    if (empty($fullName_err) && empty($position_err) /*&& empty(status_err)*/ && empty($username_err) && empty($email_err) && empty($prisoner_id_err) && empty($passwords_err) && empty($confirm_passwords_err)) {

        // Prepare an insert statement
        $sql = "INSERT INTO prisoners (fullName, username, email, prisoners_id, phoneNumber, passwords, /*role,  position, */ gender, address, age, crime, sentence_years) VALUES (?, ?, ?, ?, ?, ?,?, ?,?,?,?)";

        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param("sssssssssss", $param_fullName, $param_username, $param_email, $param_counsellor_unique_id, $param_phoneNumber, $param_passwords,  /*$param_role, $param_position, */ $param_gender, $param_address, $param_age, $param_crime, $param_sentence_years);

            // Set parameters
            $param_fullName = $fullName;
            $param_username = $username;
            $param_email = $email;
            $param_counsellor_unique_id = $prisoners_id;
            $param_phoneNumber = $phoneNumber;
            $param_passwords = password_hash($passwords, PASSWORD_DEFAULT); // Creates a password hash
            #$param_role = $role;
            $param_gender = $gender;
            $param_age = $age;
            $param_crime = $crime;
            $param_sentence_years = $sentence_years;
            #$param_position = $position;
            $param_address = $address;

            // Attempt to execute the prepared statement
            if ($stmt->execute()) {
                $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Registration successful! You can now Proceed.'];
                header("location: admin_register_councilor.php"); // Redirect to success page
                exit();
            } else {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Something went wrong. Please try again later.'];
            }

            // Close statement
            $stmt->close();
        }
    }

    // If there were errors, store them in session for display
    if (!empty ($fullName_err) || !empty($username_err) || !empty($age_err) || !empty($crime_err) || !empty($sentence_years) ||  /*!empty($position_err) || */ !empty($address_err) || !empty($email_err) || !empty($prisoner_id_err) || !empty($phoneNumber_err) || !empty($passwords_err) || !empty($confirm_passwords_err)) {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Please correct the errors below.'];
        // Store individual errors
        $_SESSION['username_err'] = $username_err;
        $_SESSION['email_err'] = $email_err;
        $_SESSION['prisoner_id_err'] = $prisoner_id_err;
        $_SESSION['phoneNumber_err'] = $phoneNumber_err;
        #$_SESSION['role_err'] = $role_err;
        #$_SESSION['position_err'] = $position_err;
        $_SESSION['address_err']= $address_err;
        $_SESSION['passwords_err'] = $passwords_err;
        $_SESSION['confirm_passwords_err'] = $confirm_passwords_err;
        $_SESSION['age_err'] = $age_err;
        $_SESSION['crime_err'] = $crime_err;
        $_SESSION['sentence_years_err'] = $sentence_years_err;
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
    <title>Admin Dashboard - PrisonGuard Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body>

   <?php include("admin_sidebar.php") ?>;
   <div id="content-admin" class="d-flex flex-column">
    <nav class="navbar navbar-expand-lg navbar-admin rounded-3">
        <div class="container-fluid">
            <span class="navbar-brand text-dark fw-bold">Admin Add Prisoners</span>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar" aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="adminNavbar">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item me-3">
                        <a class="nav-link" href="#"><i class="bi bi-exclamation-circle-fill text-warning me-1"></i> Critical Alerts</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="bi bi-question-diamond me-1"></i> Admin Help</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>


<div class="container-fluid">

            <div class="card p-3">
                <div class="register-container">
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
                <label for="PrisonerId" class="form-label">Prisoner ID</label>
                <input type="text" class="form-control <?php echo (!empty($_SESSION['prisoner_id_err'])) ? 'is-invalid' : ''; ?>" id="prisoners_id" name="prisoners_id" value="<?php echo htmlspecialchars($prisoners_id); ?>" required>
                <div class="invalid-feedback">
                    <?php echo $_SESSION['prisoner_id_err'] ?? ''; unset($_SESSION['prisoner_id_err']); ?>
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
                <label for="age" class="form-label">Age</label>
                <input type="text" class="form-control <?php echo (!empty($_SESSION['age_err'])) ? 'is-invalid' : ''; ?>" id="age" name="age" value="<?php echo htmlspecialchars($age); ?>" required>
                <div class="invalid-feedback">
                    <?php echo $_SESSION['age_err'] ?? ''; unset($_SESSION['age_err']); ?>
                </div>
            </div>


            <div class="mb-2 text-start">
                <label for="crime" class="form-label">Crime</label>
                <input type="text" class="form-control <?php echo (!empty($_SESSION['crime_err'])) ? 'is-invalid' : ''; ?>" id="crime" name="crime" value="<?php echo htmlspecialchars($crime); ?>" required>
                <div class="invalid-feedback">
                    <?php echo $_SESSION['crime_err'] ?? ''; unset($_SESSION['crime_err']); ?>
                </div>
            </div>


            <div class="mb-2 text-start">
                <label for="sentence_years" class="form-label">Sentence Years</label>
                <input type="text" class="form-control <?php echo (!empty($_SESSION['sentence_years_err'])) ? 'is-invalid' : ''; ?>" id="sentence_years" name="sentence_years" value="<?php echo htmlspecialchars($sentence_years); ?>" required>
                <div class="invalid-feedback">
                    <?php echo $_SESSION['sentence_years_err'] ?? ''; unset($_SESSION['sentence_years_err']); ?>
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
           <!-- <div class="mb-2 text-start">
                <label for="role" class="form-label">Role</label>
                <select class="form-select" id="role" name="role">
                    <option value="Counsellor" <?php echo ($role == 'Counsellor') ? 'selected' : ''; ?>>Counsellor</option>
                </select>
            </div>-->
<!--
            <div class="mb-2 text-start">
                <label for="position" class="form-label">Postion</label>
                <input type="text" class="form-control <?php echo (!empty($_SESSION['position_err'])) ? 'is-invalid' : ''; ?>" id="position" name="position" required>
                <div class="invalid-feedback">
                    <?php echo $_SESSION['position_err'] ?? ''; unset($_SESSION['position_err']); ?>
                </div>
            </div>
    -->
            <div class="mb-2 text-start">
                <label for="address" class="form-label">Address</label>
                <input type="text" class="form-control <?php echo (!empty($_SESSION['address_err'])) ? 'is-invalid' : ''; ?>" id="address" name="address" required>
                <div class="invalid-feedback">
                    <?php echo $_SESSION['address_err'] ?? ''; unset($_SESSION['address_err']); ?>
                </div>
            </div>
<!--
            <div class="mb-2 text-start">
                <label for="gender" class="form-label">Status</label>
                <select class="form-select" id="gender" name="gender">
                    <option value="Active" <?php echo ($gender == 'Active') ? 'selected' : ''; ?>>Active</option>
                    <option value="Inactive" <?php echo ($gender == 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
                </select>
            </div>
    -->

    <div class="mb-2 text-start">
                <label for="gender" class="form-label">Gender</label>
                <select class="form-select" id="gender" name="gender">
                    <option value="Male" <?php echo ($gender == 'Male') ? 'selected' : ''; ?>>Male</option>
                    <option value="Female" <?php echo ($gender == 'Female') ? 'selected' : ''; ?>>Female</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Add Prisoner</button>
        </form>
    </div>
            </div>
        </div>
        </body>
        </html>