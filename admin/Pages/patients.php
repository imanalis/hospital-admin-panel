<?php
require_once __DIR__ . '/../Includes/db.php';
include __DIR__ . '/admin.header.php';

// Fetch all patients with city names (if city_id is set)
$result = $conn->query("
    SELECT p.*, c.city_name 
    FROM patients p 
    LEFT JOIN cities c ON p.city_id = c.city_id
");
?>

<div class="container mt-4">
    <h1>Patients List</h1>
    <a href="add_patient.php" class="btn btn-primary mb-3">Add Patient</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Date of Birth</th>
                <th>Gender</th>
                <th>Email</th>
                <th>Phone</th>
                <th>City</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['patient_id'] ?></td>
                <td><?= htmlspecialchars($row['patient_name']) ?></td>
                <td><?= $row['date_of_birth'] ?></td>
                <td><?= htmlspecialchars($row['gender']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['phone']) ?></td>
                <td><?= htmlspecialchars($row['city_name'] ?? 'N/A') ?></td>
                <td>
                    <a href="edit_patient.php?id=<?= $row['patient_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="delete_patient.php?id=<?= $row['patient_id'] ?>" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/admin.footer.php'; ?>
