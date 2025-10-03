<?php
require_once __DIR__ . '/../Includes/db.php';
include __DIR__ . '/admin.header.php';

if(!isset($_GET['id'])){
    header("Location: availability.php");
    exit();
}

$availability_id = intval($_GET['id']);

// Fetch current availability
$stmt = $conn->prepare("SELECT * FROM availability WHERE availability_id = ?");
$stmt->bind_param("i", $availability_id);
$stmt->execute();
$result = $stmt->get_result();
$availability = $result->fetch_assoc();
$stmt->close();

if(!$availability){
    echo "<div class='alert alert-danger'>Availability not found.</div>";
    exit();
}

// Fetch doctors for dropdown
$doctors_result = $conn->query("SELECT doctor_id, doctor_name FROM doctors ORDER BY doctor_name ASC");

// Handle form submission
if(isset($_POST['submit'])){
    $doctor_id = $_POST['doctor_id'];
    $available_date = $_POST['available_date'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];

    if(empty($doctor_id) || empty($available_date) || empty($start_time) || empty($end_time)){
        echo "<div class='alert alert-danger'>Please fill all fields.</div>";
    } else {
        // Check for overlapping slots
        $stmt_check = $conn->prepare("
            SELECT * FROM availability 
            WHERE doctor_id = ? AND available_date = ? AND availability_id != ? AND (
                (? BETWEEN start_time AND end_time) OR
                (? BETWEEN start_time AND end_time) OR
                (start_time BETWEEN ? AND ?) OR
                (end_time BETWEEN ? AND ?)
            )
        ");
        $stmt_check->bind_param("isissssss", $doctor_id, $available_date, $availability_id, $start_time, $end_time, $start_time, $end_time, $start_time, $end_time);
        $stmt_check->execute();
        $check_result = $stmt_check->get_result();

        if($check_result->num_rows > 0){
            echo "<div class='alert alert-danger'>This time slot overlaps with existing availability.</div>";
        } else {
            $stmt = $conn->prepare("UPDATE availability SET doctor_id = ?, available_date = ?, start_time = ?, end_time = ? WHERE availability_id = ?");
            $stmt->bind_param("isssi", $doctor_id, $available_date, $start_time, $end_time, $availability_id);
            if($stmt->execute()){
                header("Location: availability.php");
                exit();
            } else {
                echo "<div class='alert alert-danger'>Error updating availability: ".$conn->error."</div>";
            }
        }
    }
}
?>

<div class="container mt-4">
    <h1>Edit Availability</h1>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Doctor</label>
            <select name="doctor_id" class="form-select" required>
                <option value="">Select Doctor</option>
                <?php while($doctor = $doctors_result->fetch_assoc()): ?>
                    <option value="<?= $doctor['doctor_id'] ?>" <?= $availability['doctor_id'] == $doctor['doctor_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($doctor['doctor_name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Date</label>
            <input type="date" name="available_date" class="form-control" value="<?= $availability['available_date'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Start Time</label>
            <input type="time" name="start_time" class="form-control" value="<?= $availability['start_time'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">End Time</label>
            <input type="time" name="end_time" class="form-control" value="<?= $availability['end_time'] ?>" required>
        </div>

        <button type="submit" name="submit" class="btn btn-success">Update Availability</button>
    </form>
</div>

<?php include __DIR__ . '/admin.footer.php'; ?>
