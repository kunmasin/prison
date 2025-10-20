<?php
session_start();
require_once 'config.php';

$id = $_GET['id'];

$stmt = $mysqli->prepare("DELETE FROM counsellor_schedule WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: view_schedule.php");
exit;
