<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $report_id = isset($_POST['report_id']) ? intval($_POST['report_id']) : 0;
    $admin_reply = trim($_POST['admin_reply']);
    $report_type = isset($_POST['report_type']) ? $_POST['report_type'] : '';

    if ($report_id > 0 && $admin_reply !== '' && in_array($report_type, ['warden', 'counsellor'])) {
        if ($report_type === 'warden') {
            $stmt = $mysqli->prepare("UPDATE warden_reports SET admin_reply = ? WHERE id = ?");
        } elseif ($report_type === 'counsellor') {
            $stmt = $mysqli->prepare("UPDATE counsellor_reports SET admin_reply = ? WHERE id = ?");
        }

        $stmt->bind_param("si", $admin_reply, $report_id);

        if ($stmt->execute()) {
            $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Reply sent successfully.'];
        } else {
            $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Failed to update report.'];
        }

        $stmt->close();
    } else {
        $_SESSION['flash_message'] = ['type' => 'warning', 'message' => 'Invalid input.'];
    }

    header("Location: admin_reports.php");
    exit;
}
?>
