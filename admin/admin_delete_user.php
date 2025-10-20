<!-- delete_user.php -->
<?php
require 'config.php';
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

$id = $_GET['id'] ?? null;
if ($id) {
    // Ensure the ID is an integer and exists
    $check = $mysqli->prepare("SELECT id FROM prisoners WHERE id = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $stmt = $mysqli->prepare("DELETE FROM prisoners WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
    $check->close();
}
header('Location: admin_user_management.php');
exit();
