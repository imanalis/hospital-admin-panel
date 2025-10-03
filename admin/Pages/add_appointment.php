<?php
require_once __DIR__ . '/../Includes/db.php';
include __DIR__ . '/admin.header.php';

// Fetch patients and doctors for dropdowns
$patients_result = $conn->query("SELECT patient_id, patient_name FROM patients ORDER BY patient_name ASC");
$doctors_result = $conn->query("SELECT doctor_id, doctor_name FROM doctors ORDER BY doctor_name ASC");

if(isset($_POST['submit'])) {
    $patient_id = $_POST['patient_id'];
    $doctor_id = $_POST['doctor_id'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $status = $_POST['status'];
    $notes = trim($_POST['notes']);

    // Basic validation
    if(empty($patient_id) || empty($doctor_id) || empty($appointment_date) || empty($appointment_time) || empty($status)) {
        echo "<div class='alert alert-danger'>Please fill in all required fields.</div>";
    } else {
        // Check if the doctor already has an appointment at the same date & time
        $stmt_check = $conn->prepare("
            SELECT * FROM appointments 
            WHERE doctor_id = ? AND appointment_date = ? AND appointment_time = ?
        ");
        $stmt_check->bind_param("iss", $doctor_id, $appointment_date, $appointment_time);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();

        if($result_check->num_rows > 0){
            echo "<div class='alert alert-danger'>This doctor already has an appointment at this time.</div>";
        } else {
            // Insert appointment
            $stmt = $conn->prepare("
                INSERT INTO appointments 
                (patient_id, doctor_id, appointment_date, appointment_time, status, notes) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->bind_param("iissss", $patient_id, $doctor_id, $appointment_date, $appointment_time, $status, $notes);

            if($stmt->execute()){
                $stmt->close();
                header("Location: appointments.php");
                exit();
            } else {
                echo "<div class='alert alert-danger'>Error adding appointment: ".$conn->error."</div>";
            }
        }
    }
}
?>

<div class="container mt-4">
    <h1>Add Appointment</h1>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Patient</label>
            <select name="patient_id" class="form-select" required>
                <option value="">Select Patient</option>
                <?php while($patient = $patients_result->fetch_assoc()): ?>
                    <option value="<?= $patient['patient_id'] ?>"><?= htmlspecialchars($patient['patient_name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Doctor</label>
            <select name="doctor_id" class="form-select" required>
                <option value="">Select Doctor</option>
                <?php while($doctor = $doctors_result->fetch_assoc()): ?>
                    <option value="<?= $doctor['doctor_id'] ?>"><?= htmlspecialchars($doctor['doctor_name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Appointment Date</label>
            <input type="date" name="appointment_date" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Appointment Time</label>
            <input type="time" name="appointment_time" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
                <option value="booked" selected>Booked</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Notes</label>
            <textarea name="notes" class="form-control"></textarea>
        </div>

        <button type="submit" name="submit" class="btn btn-success">Add Appointment</button>
    </form>
</div>

<?php include __DIR__ . '/admin.footer.php'; ?>
