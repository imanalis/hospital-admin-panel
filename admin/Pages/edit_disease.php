<?php
require_once __DIR__ . '/../Includes/db.php';
include __DIR__ . '/admin.header.php';

if(!isset($_GET['id'])) {
    header("Location: diseases.php");
    exit();
}

$disease_id = intval($_GET['id']);

// Fetch disease data
$stmt = $conn->prepare("SELECT * FROM diseases WHERE disease_id = ?");
$stmt->bind_param("i", $disease_id);
$stmt->execute();
$result = $stmt->get_result();
$disease = $result->fetch_assoc();
$stmt->close();

if(!$disease){
    echo "<div class='alert alert-danger'>Disease not found.</div>";
    exit();
}

// Handle form submission
if(isset($_POST['submit'])) {
    $disease_name = trim($_POST['disease_name']);
    $description = trim($_POST['description']);

    if(empty($disease_name) || empty($description)) {
        echo "<div class='alert alert-danger'>Please fill in all required fields.</div>";
    } else {
        $stmt = $conn->prepare("UPDATE diseases SET disease_name = ?, description = ? WHERE disease_id = ?");
        $stmt->bind_param("ssi", $disease_name, $description, $disease_id);

        if($stmt->execute()) {
            $stmt->close();
            header("Location: diseases.php");
            exit();
        } else {
            echo "<div class='alert alert-danger'>Error updating disease: " . $conn->error . "</div>";
        }
    }
}
?>

<div class="container mt-4">
    <h1>Edit Disease</h1>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Disease Name</label>
            <input type="text" name="disease_name" class="form-control" value="<?= htmlspecialchars($disease['disease_name']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" required><?= htmlspecialchars($disease['description']) ?></textarea>
        </div>

        <button type="submit" name="submit" class="btn btn-success">Update Disease</button>
    </form>
</div>

<?php include __DIR__ . '/admin.footer.php'; ?>
