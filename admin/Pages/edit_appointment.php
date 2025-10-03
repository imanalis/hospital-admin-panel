<?php
require_once __DIR__ . '/../Includes/db.php';
include __DIR__ . '/admin.header.php';

if(!isset($_GET['id'])) {
    header("Location: appointments.php");
    exit();
}

$appointment_id = intval($_GET['id']);

// Fetch appointment data
$stmt = $conn->prepare("SELECT * FROM appointments WHERE appointment_id = ?");
$stmt->bind_param("i", $appointment_id);
$stmt->execute();
$result = $stmt->get_result();
$appointment = $result->fetch_assoc();
$stmt->close();

if(!$appointment){
    echo "<div class='alert alert-danger'>Appointment not found.</div>";
    exit();
}

// Fetch patients and doctors for dropdowns
$patients_result = $conn->query("SELECT patient_id, patient_name FROM patients ORDER BY patient_name ASC");
$doctors_result = $conn->query("SELECT doctor_id, doctor_name FROM doctors ORDER BY doctor_name ASC");

// Handle form submission
if(isset($_POST['submit'])){
    $patient_id = $_POST['patient_id'];
    $doctor_id = $_POST['doctor_id'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $status = $_POST['status'];
    $notes = trim($_POST['notes']);

    if(empty($patient_id) || empty($doctor_id) || empty($appointment_date) || empty($appointment_time) || empty($status)){
        echo "<div class='alert alert-danger'>Please fill in all required fields.</div>";
    } else {
        // Check for double booking
        $stmt_check = $conn->prepare("
            SELECT * FROM appointments 
            WHERE doctor_id = ? AND appointment_date = ? AND appointment_time = ? AND appointment_id != ?
        ");
        $stmt_check->bind_param("issi", $doctor_id, $appointment_date, $appointment_time, $appointment_id);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();

        if($result_check->num_rows > 0){
            echo "<div class='alert alert-danger'>This doctor already has an appointment at this date & time.</div>";
        } else {
            $stmt = $conn->prepare("
                UPDATE appointments 
                SET patient_id = ?, doctor_id = ?, appointment_date = ?, appointment_time = ?, status = ?, notes = ? 
                WHERE appointment_id = ?
            ");
            $stmt->bind_param("iissssi", $patient_id, $doctor_id, $appointment_date, $appointment_time, $status, $notes, $appointment_id);

            if($stmt->execute()){
                $stmt->close();
                header("Location: appointments.php");
                exit();
            } else {
                echo "<div class='alert alert-danger'>Error updating appointment: ".$conn->error."</div>";
            }
        }
    }
}
?>

<div class="container mt-4">
    <h1>Edit Appointment</h1>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Patient</label>
            <select name="patient_id" class="form-select" required>
                <option value="">Select Patient</option>
                <?php while($patient = $patients_result->fetch_assoc()): ?>
                    <option value="<?= $patient['patient_id'] ?>" <?= $appointment['patient_id'] == $patient['patient_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($patient['patient_name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Doctor</label>
            <select name="doctor_id" class="form-select" required>
                <option value="">Select Doctor</option>
                <?php while($doctor = $doctors_result->fetch_assoc()): ?>
                    <option value="<?= $doctor['doctor_id'] ?>" <?= $appointment['doctor_id'] == $doctor['doctor_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($doctor['doctor_name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Appointment Date</label>
            <input type="date" name="appointment_date" class="form-control" value="<?= date('Y-m-d', strtotime($appointment['appointment_date'])) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Appointment Time</label>
            <input type="time" name="appointment_time" class="form-control" value="<?= date('H:i', strtotime($appointment['appointment_time'])) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
                <option value="booked" <?= $appointment['status'] == 'booked' ? 'selected' : '' ?>>Booked</option>
                <option value="completed" <?= $appointment['status'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                <option value="cancelled" <?= $appointment['status'] == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Notes</label>
            <textarea name="notes" class="form-control"><?= htmlspecialchars($appointment['notes']) ?></textarea>
        </div>

        <button type="submit" name="submit" class="btn btn-success">Update Appointment</button>
    </form>
</div>

<?php include __DIR__ . '/admin.footer.php'; ?>
