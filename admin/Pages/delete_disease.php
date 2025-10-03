<?php
require_once __DIR__ . '/../Includes/db.php';

if(!isset($_GET['id'])) {
    header("Location: diseases.php");
    exit();
}

$disease_id = intval($_GET['id']);

// Delete disease
$stmt = $conn->prepare("DELETE FROM diseases WHERE disease_id = ?");
$stmt->bind_param("i", $disease_id);

if($stmt->execute()) {
    $stmt->close();
    header("Location: diseases.php");
    exit();
} else {
    echo "<div class='alert alert-danger'>Error deleting disease: " . $conn->error . "</div>";
}
?>
