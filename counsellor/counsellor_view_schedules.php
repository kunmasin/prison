<?php
session_start();
require_once 'config.php';

// Get current counsellor's ID
$counsellor_id = $_SESSION["user_id"];

// Fetch scheduled sessions
$sql = "SELECT s.*, p.full_name AS prisoner_name
        FROM counsellor_schedule s
        LEFT JOIN prisoners p ON s.prisoner_id = p.id
        WHERE s.counsellor_id = ?
        ORDER BY s.schedule_date, s.schedule_time";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $counsellor_id);
$stmt->execute();
$result = $stmt->get_result();

// Add this filter condition to SQL
$sql = "SELECT s.*, p.full_name AS prisoner_name
        FROM counsellor_schedule s
        LEFT JOIN prisoners p ON s.prisoner_id = p.id
        WHERE s.counsellor_id = ? AND s.schedule_date < CURDATE()
        ORDER BY s.schedule_date DESC, s.schedule_time DESC";

?>

<h2>Your Scheduled Sessions</h2>
<table class="table table-striped">
    <thead>
        <tr>
            <th>Date</th><th>Time</th><th>Prisoner</th><th>Type</th><th>Location</th><th>Remarks</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['schedule_date'] ?></td>
            <td><?= $row['schedule_time'] ?></td>
            <td><?= $row['prisoner_name'] ?? 'General Session' ?></td>
            <td><?= ucfirst($row['session_type']) ?></td>
            <td><?= $row['location'] ?></td>
            <td><?= $row['remarks'] ?></td>
            <td>
                <a href="edit_schedule.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="delete_schedule.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this schedule?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>


<h4>Past Sessions</h4>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Date</th><th>Time</th><th>Prisoner</th><th>Type</th><th>Location</th><th>Remarks</th>
        </tr>
    </thead>
    <tbody>
    <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['schedule_date'] ?></td>
            <td><?= $row['schedule_time'] ?></td>
            <td><?= $row['prisoner_name'] ?? 'General' ?></td>
            <td><?= ucfirst($row['session_type']) ?></td>
            <td><?= $row['location'] ?></td>
            <td><?= $row['remarks'] ?></td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<div class="mb-3 text-end">
    <button onclick="window.print()" class="btn btn-outline-primary"><i class="bi bi-printer"></i> Print Schedule</button>
</div>

