<?php
require_once __DIR__ . '/../Includes/db.php';

if(isset($_GET['id']) && is_numeric($_GET['id'])) {
    $doctor_id = $_GET['id'];

    // 1. Delete related availability records
    $stmt = $conn->prepare("DELETE FROM availability WHERE doctor_id = ?");
    $stmt->bind_param("i", $doctor_id);
    $stmt->execute();
    $stmt->close();

    // 2. Delete the doctor
    $stmt = $conn->prepare("DELETE FROM doctors WHERE doctor_id = ?");
    $stmt->bind_param("i", $doctor_id);

    if($stmt->execute()) {
        $stmt->close();
        header("Location: doctors.php");
        exit();
    } else {
        echo "Error deleting doctor: " . $conn->error;
    }
} else {
    echo "Invalid doctor ID.";
}
?>
