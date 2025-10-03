<?php
require_once __DIR__ . '/../Includes/db.php';

if(!isset($_GET['id'])){
    header("Location: availability.php");
    exit();
}

$availability_id = intval($_GET['id']);

$stmt = $conn->prepare("DELETE FROM availability WHERE availability_id = ?");
$stmt->bind_param("i", $availability_id);

if($stmt->execute()){
    $stmt->close();
    header("Location: availability.php");
    exit();
} else {
    echo "<div class='alert alert-danger'>Error deleting availability: ".$conn->error."</div>";
}
?>
