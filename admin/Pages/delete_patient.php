<?php
require_once __DIR__ . '/../Includes/db.php';

if(!isset($_GET['id'])) {
    header("Location: patients.php");
    exit();
}

$patient_id = intval($_GET['id']);

// Delete related appointments first
$stmt1 = $conn->prepare("DELETE FROM appointments WHERE patient_id = ?");
$stmt1->bind_param("i", $patient_id);
$stmt1->execute();
$stmt1->close();

// Then delete the patient
$stmt2 = $conn->prepare("DELETE FROM patients WHERE patient_id = ?");
$stmt2->bind_param("i", $patient_id);

if($stmt2->execute()) {
    $stmt2->close();
    header("Location: patients.php");
    exit();
} else {
    echo "<div class='alert alert-danger'>Error deleting patient: ".$conn->error."</div>";
}
?>
