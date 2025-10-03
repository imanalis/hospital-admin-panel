<?php
require_once __DIR__ . '/../Includes/db.php';  // Database connection
include __DIR__ . '/admin.header.php';         // Admin header

// Correct query using your actual column names
$result = $conn->query("
    SELECT d.*, c.city_name 
    FROM doctors d 
    LEFT JOIN cities c ON d.city_id = c.city_id
");
?>

<div class="container mt-4">
    <h1>Doctors List</h1>
    <a href="add_doctor.php" class="btn btn-primary mb-3">Add Doctor</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Clinic Address</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Specialty</th>
                <th>City</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['doctor_id'] ?></td>
                <td><?= $row['doctor_name'] ?></td>
                <td><?= $row['clinic_address'] ?></td>
                <td><?= $row['phone'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['specialty'] ?></td>
                <td><?= $row['city_name'] ?></td>
                <td>
                    <a href="edit_doctor.php?id=<?= $row['doctor_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="delete_doctor.php?id=<?= $row['doctor_id'] ?>" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/admin.footer.php'; ?>
