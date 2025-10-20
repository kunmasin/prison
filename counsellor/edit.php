<?php
session_start();
require_once 'config.php';

$id = $_GET['id'];
$sql = "SELECT * FROM counsellor_schedule WHERE id = ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$schedule = $stmt->get_result()->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = $_POST["schedule_date"];
    $time = $_POST["schedule_time"];
    $type = $_POST["session_type"];
    $location = $_POST["location"];
    $remarks = $_POST["remarks"];

    $update = $mysqli->prepare("UPDATE counsellor_schedule SET schedule_date=?, schedule_time=?, session_type=?, location=?, remarks=? WHERE id=?");
    $update->bind_param("sssssi", $date, $time, $type, $location, $remarks, $id);
    $update->execute();
    header("Location: view_schedule.php");
    exit;
}
?>

<form method="POST">
    <input type="date" name="schedule_date" value="<?= $schedule['schedule_date'] ?>" required><br>
    <input type="time" name="schedule_time" value="<?= $schedule['schedule_time'] ?>" required><br>
    <select name="session_type">
        <option value="one-on-one" <?= $schedule['session_type'] == 'one-on-one' ? 'selected' : '' ?>>One-on-One</option>
        <option value="group" <?= $schedule['session_type'] == 'group' ? 'selected' : '' ?>>Group</option>
        <option value="general" <?= $schedule['session_type'] == 'general' ? 'selected' : '' ?>>General</option>
    </select><br>
    <input type="text" name="location" value="<?= $schedule['location'] ?>" required><br>
    <textarea name="remarks"><?= $schedule['remarks'] ?></textarea><br>
    <button type="submit">Update Schedule</button>
</form>
