<?php
// auth_check.php
session_start();
require_once 'config.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: ../login.php");
    exit;
}

$username = $_SESSION['username'] ?? '';
$session_token = $_SESSION['session_token'] ?? '';
$role = strtolower($_SESSION['role'] ?? '');

$role_tables = [
    'head_of_prison' => 'head_of_prison',
    'warden' => 'wardens',
    'counsellor' => 'counsellors',
    'prisoner' => 'prisoners'
];

if (!isset($role_tables[$role])) {
    die("Unauthorized role detected.");
}

$table = $role_tables[$role];

$sql = "SELECT session_token FROM `$table` WHERE username = ? LIMIT 1";
if ($stmt = $mysqli->prepare($sql)) {
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->bind_result($db_token);
    if ($stmt->fetch()) {
        if ($db_token !== $session_token) {
            session_destroy();
            header("Location: ../login.php");
            exit;
        }
    } else {
        session_destroy();
        header("Location: ../login.php");
        exit;
    }
    $stmt->close();
} else {
    die("SQL error: " . $mysqli->error);
}
