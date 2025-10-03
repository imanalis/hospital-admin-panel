<?php
require_once __DIR__ . '/../Includes/db.php';
include __DIR__ . '/admin.header.php';

// Handle Add Disease
if(isset($_POST['add_submit'])) {
    $disease_name = trim($_POST['disease_name']);
    $description = trim($_POST['description']);

    if(empty($disease_name)) {
        echo "<div class='alert alert-danger'>Disease name is required.</div>";
    } else {
        $stmt = $conn->prepare("INSERT INTO diseases (disease_name, description) VALUES (?, ?)");
        $stmt->bind_param("ss", $disease_name, $description);
        if($stmt->execute()) {
            $stmt->close();
            header("Location: diseases.php");
            exit();
        } else {
            echo "<div class='alert alert-danger'>Error adding disease: ".$conn->error."</div>";
        }
    }
}

// Fetch all diseases
$diseases_result = $conn->query("SELECT * FROM diseases ORDER BY disease_name ASC");
?>

<div class="container mt-4">
    <h1>Diseases</h1>

    <!-- Add Disease Form -->
    <form method="POST" class="mb-4">
        <div class="mb-3">
            <label class="form-label">Disease Name</label>
            <input type="text" name="disease_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>
        <button type="submit" name="add_submit" class="btn btn-success">Add Disease</button>
    </form>

    <!-- Diseases Table -->
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Disease Name</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($disease = $diseases_result->fetch_assoc()): ?>
            <tr>
                <td><?= $disease['disease_id'] ?></td>
                <td><?= htmlspecialchars($disease['disease_name']) ?></td>
                <td><?= htmlspecialchars($disease['description']) ?></td>
                <td>
                    <!-- Link to edit page -->
                    <a href="edit_disease.php?id=<?= $disease['disease_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="delete_disease.php?id=<?= $disease['disease_id'] ?>" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/admin.footer.php'; ?>
