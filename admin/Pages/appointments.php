<?php
require_once __DIR__ . '/../Includes/db.php';
include __DIR__ . '/admin.header.php';

// Fetch appointments with patient and doctor names
$result = $conn->query("
    SELECT a.*, p.patient_name, d.doctor_name 
    FROM appointments a
    JOIN patients p ON a.patient_id = p.patient_id
    JOIN doctors d ON a.doctor_id = d.doctor_id
    ORDER BY a.appointment_date DESC, a.appointment_time DESC
");
?>

<div class="container mt-4">
    <h1>Appointments</h1>
    <a href="add_appointment.php" class="btn btn-primary mb-3">Add Appointment</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Patient</th>
                <th>Doctor</th>
                <th>Date & Time</th>
                <th>Status</th>
                <th>Notes</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['appointment_id'] ?></td>
                <td><?= htmlspecialchars($row['patient_name']) ?></td>
                <td><?= htmlspecialchars($row['doctor_name']) ?></td>
                <td>
                    <?= date('Y-m-d', strtotime($row['appointment_date'])) ?>
                    <?= date('H:i', strtotime($row['appointment_time'])) ?>
                </td>
                <td><?= ucfirst(htmlspecialchars($row['status'])) ?></td>
                <td><?= htmlspecialchars($row['notes']) ?></td>
                <td>
                    <a href="edit_appointment.php?id=<?= $row['appointment_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="delete_appointment.php?id=<?= $row['appointment_id'] ?>" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/admin.footer.php'; ?>
