<?php
require_once __DIR__ . '/../Includes/db.php';

if(!isset($_GET['id'])){
    header("Location: appointments.php");
    exit();
}

$appointment_id = intval($_GET['id']);

// Optional: Check if appointment exists
$stmt = $conn->prepare("SELECT * FROM appointments WHERE appointment_id = ?");
$stmt->bind_param("i", $appointment_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    $stmt->close();
    echo "<div class='alert alert-danger'>Appointment not found.</div>";
    exit();
}
$stmt->close();

// Delete appointment
$stmt_delete = $conn->prepare("DELETE FROM appointments WHERE appointment_id = ?");
$stmt_delete->bind_param("i", $appointment_id);

if($stmt_delete->execute()){
    $stmt_delete->close();
    header("Location: appointments.php");
    exit();
} else {
    echo "<div class='alert alert-danger'>Error deleting appointment: ".$conn->error."</div>";
}
?>
