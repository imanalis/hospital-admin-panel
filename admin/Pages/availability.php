<?php
require_once __DIR__ . '/../Includes/db.php';
include __DIR__ . '/admin.header.php';

// Fetch doctors for dropdown
$doctors_result = $conn->query("SELECT doctor_id, doctor_name FROM doctors ORDER BY doctor_name ASC");

// Check if we are editing
$editing = isset($_GET['id']);
$availability = [];

if ($editing) {
    $availability_id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM availability WHERE availability_id = ?");
    $stmt->bind_param("i", $availability_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $availability = $result->fetch_assoc();
    $stmt->close();

    if (!$availability) {
        echo "<div class='alert alert-danger'>Availability not found.</div>";
        exit();
    }
}

// Handle form submission
if (isset($_POST['submit'])) {
    $doctor_id = $_POST['doctor_id'];
    $available_date = $_POST['available_date'];
    $available_day = $_POST['available_day'];
    $available_week = $_POST['available_week'];
    $available_month = $_POST['available_month'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];

    // Basic validation
    if (empty($doctor_id) || empty($available_date) || empty($available_day) || empty($available_week) || empty($available_month) || empty($start_time) || empty($end_time)) {
        echo "<div class='alert alert-danger'>Please fill in all required fields.</div>";
    } else {
        if ($editing) {
            $stmt = $conn->prepare("UPDATE availability SET doctor_id=?, available_date=?, available_day=?, available_week=?, available_month=?, start_time=?, end_time=? WHERE availability_id=?");
            $stmt->bind_param("isssissi", $doctor_id, $available_date, $available_day, $available_week, $available_month, $start_time, $end_time, $availability_id);
        } else {
            $stmt = $conn->prepare("INSERT INTO availability (doctor_id, available_date, available_day, available_week, available_month, start_time, end_time) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("isssiss", $doctor_id, $available_date, $available_day, $available_week, $available_month, $start_time, $end_time);
        }

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: availability.php");
            exit();
        } else {
            echo "<div class='alert alert-danger'>Error saving availability: " . $conn->error . "</div>";
        }
    }
}

// Fetch all availability records
$avail_result = $conn->query("
    SELECT a.*, d.doctor_name 
    FROM availability a
    JOIN doctors d ON a.doctor_id = d.doctor_id
    ORDER BY a.available_date DESC
");
?>
<h2>All Availabilities</h2>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Doctor</th>
                <th>Date</th>
                <th>Day</th>
                <th>Week</th>
                <th>Month</th>
                <th>Start Time</th>
                <th>End Time</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $avail_result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['availability_id'] ?></td>
                    <td><?= htmlspecialchars($row['doctor_name']) ?></td>
                    <td><?= $row['available_date'] ?></td>
                    <td><?= $row['available_day'] ?></td>
                    <td><?= $row['available_week'] ?></td>
                    <td><?= $row['available_month'] ?></td>
                    <td><?= $row['start_time'] ?></td>
                    <td><?= $row['end_time'] ?></td>
                    <td>
                        <a href="availability.php?id=<?= $row['availability_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="delete_availability.php?id=<?= $row['availability_id'] ?>" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<div class="container mt-4">
    <h1><?= $editing ? 'Edit' : 'Add' ?> Doctor Availability</h1>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Doctor</label>
            <select name="doctor_id" class="form-select" required>
                <option value="">Select Doctor</option>
                <?php while ($doctor = $doctors_result->fetch_assoc()): ?>
                    <option value="<?= $doctor['doctor_id'] ?>" <?= $editing && isset($availability['doctor_id']) && $availability['doctor_id']==$doctor['doctor_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($doctor['doctor_name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Date</label>
            <input type="date" name="available_date" class="form-control" 
                   value="<?= $editing ? ($availability['available_date'] ?? '') : '' ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Day</label>
            <select name="available_day" class="form-select" required>
                <?php 
                $days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
                foreach($days as $day): ?>
                    <option value="<?= $day ?>" 
                        <?= $editing && isset($availability['available_day']) && $availability['available_day']==$day ? 'selected' : '' ?>>
                        <?= $day ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Week</label>
            <input type="number" name="available_week" class="form-control" min="1" max="5" 
                   value="<?= $editing ? ($availability['available_week'] ?? '') : '' ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Month</label>
            <select name="available_month" class="form-select" required>
                <?php 
                $months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
                foreach($months as $month): ?>
                    <option value="<?= $month ?>" 
                        <?= $editing && isset($availability['available_month']) && $availability['available_month']==$month ? 'selected' : '' ?>>
                        <?= $month ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Start Time</label>
            <input type="time" name="start_time" class="form-control" value="<?= $editing ? ($availability['start_time'] ?? '') : '' ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">End Time</label>
            <input type="time" name="end_time" class="form-control" value="<?= $editing ? ($availability['end_time'] ?? '') : '' ?>" required>
        </div>

        <button type="submit" name="submit" class="btn btn-success"><?= $editing ? 'Update' : 'Add' ?></button>
    </form>

    <hr>

    
</div>

<?php include __DIR__ . '/admin.footer.php'; ?>
