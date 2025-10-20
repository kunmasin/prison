<?php
session_start();
require_once 'config.php';

$username = $passwords = "";
$username_err = $passwords_err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty(trim($_POST["username"]))) {
        $username_err = "Please enter username.";
    } else {
        $username = trim($_POST["username"]);
    }

    if (empty(trim($_POST["passwords"]))) {
        $passwords_err = "Please enter your password.";
    } else {
        $passwords = trim($_POST["passwords"]);
    }

    if (empty($username_err) && empty($passwords_err)) {
        $userTypes = [
            'head_of_prison' => [
                'table' => 'head_of_prison',
                'id_field' => 'admin_id',
                'password_field' => 'passwords',
                'redirect' => 'admin/admin_dashboard.php'
            ],
            'counsellors' => [
                'table' => 'counsellors',
                'id_field' => 'counsellor_unique_id',
                'password_field' => 'passwords',
                'redirect' => 'counsellor/counsellor_dashboard.php'
            ],
            'wardens' => [
                'table' => 'wardens',
                'id_field' => 'warden_unique_id',
                'password_field' => 'passwords',
                'redirect' => 'warden/warden_dashboard.php'
            ],
            'prisoners' => [
                'table' => 'prisoners',
                'id_field' => 'prisoners_id',
                'password_field' => 'passwords',
                'redirect' => 'prisoner/prisoner_dashboard.php'
            ]
        ];

        foreach ($userTypes as $role_key => $info) {
            $sql = "SELECT {$info['id_field']} AS id, username, {$info['password_field']} AS passwords, role, fullName 
        FROM {$info['table']} 
        WHERE username = ? LIMIT 1";

            if ($stmt = $mysqli->prepare($sql)) {
                $stmt->bind_param("s", $username);
                if ($stmt->execute()) {
                    $stmt->store_result();
                    if ($stmt->num_rows == 1) {
                        $stmt->bind_result($id, $db_username, $db_password, $db_role, $db_fullName);
                        if ($stmt->fetch()) {
                            if ($passwords === $db_password) { // If password is plain text
                                session_regenerate_id();
                                $_SESSION["loggedin"] = true;
                                $_SESSION["id"] = $id;
                                $_SESSION["username"] = $db_username;
                                $_SESSION["role"] = ucfirst(strtolower($db_role));
                                $_SESSION["fullName"] = $db_fullName;

                                header("Location: " . $info['redirect']);
                                exit;
                            }
                        }
                    }
                }
                $stmt->close();
            }
        }

        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Invalid username or password.'];
    }

    if (!empty($username_err) || !empty($passwords_err)) {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Please correct the errors below.'];
        $_SESSION['username_err'] = $username_err;
        $_SESSION['passwords_err'] = $passwords_err;
    }
}
$mysqli->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - PrisonGuard Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(rgba(10, 30, 50,0.9), rgba(31, 7, 127, 0.2)), url("images/jail.jpg");
            background-size: cover;
            background-repeat: no-repeat;
        }
        .login-container {
            background: rgba(0, 0, 0, 0.6);
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(255, 255, 255, 0.3);
            width: 100%;
            max-width: 400px;
            color: white;
            text-align: center;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.25);
            border-color: #007bff;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            padding: 10px 20px;
            width: 100%;
            margin-top: 15px;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }
        .invalid-feedback {
            display: block;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h4>Login to Crime-Prisoner Counselling System</h4>

        <?php
        if (isset($_SESSION['flash_message'])) {
            $msg_type = $_SESSION['flash_message']['type'];
            $msg_text = $_SESSION['flash_message']['message'];
            echo '<div class="alert alert-' . $msg_type . ' alert-dismissible fade show" role="alert">' . $msg_text . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
            unset($_SESSION['flash_message']);
        }
        ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
            <div class="mb-3 text-start">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control <?php echo (!empty($_SESSION['username_err'])) ? 'is-invalid' : ''; ?>" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" required>
                <div class="invalid-feedback">
                    <?php echo $_SESSION['username_err'] ?? ''; unset($_SESSION['username_err']); ?>
                </div>
            </div>
            <div class="mb-3 text-start">
                <label for="passwords" class="form-label">Password</label>
                <input type="password" class="form-control <?php echo (!empty($_SESSION['passwords_err'])) ? 'is-invalid' : ''; ?>" id="passwords" name="passwords" required>
                <div class="invalid-feedback">
                    <?php echo $_SESSION['passwords_err'] ?? ''; unset($_SESSION['passwords_err']); ?>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Login</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
