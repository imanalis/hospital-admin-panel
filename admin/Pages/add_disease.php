<?php
require_once __DIR__ . '/../Includes/db.php';
include __DIR__ . '/admin.header.php';

if(isset($_POST['submit'])) {
    $disease_name = trim($_POST['disease_name']);
    $description = trim($_POST['description']);

    if(empty($disease_name) || empty($description)) {
        echo "<div class='alert alert-danger'>Please fill in all required fields.</div>";
    } else {
        $stmt = $conn->prepare("INSERT INTO diseases (disease_name, description) VALUES (?, ?)");
        $stmt->bind_param("ss", $disease_name, $description);

        if($stmt->execute()) {
            $stmt->close();
            header("Location: diseases.php");
            exit();
        } else {
            echo "<div class='alert alert-danger'>Error adding disease: " . $conn->error . "</div>";
        }
    }
}
?>

<div class="container mt-4">
    <h1>Add Disease</h1>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Disease Name</label>
            <input type="text" name="disease_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" required></textarea>
        </div>

        <button type="submit" name="submit" class="btn btn-success">Add Disease</button>
    </form>
</div>

<?php include __DIR__ . '/admin.footer.php'; ?>
