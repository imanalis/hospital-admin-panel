<?php
require_once __DIR__ . '/../Includes/db.php';
include __DIR__ . '/admin.header.php';

if(!isset($_GET['id'])) {
    header("Location: patients.php");
    exit();
}

$patient_id = intval($_GET['id']);

// Fetch patient data
$stmt = $conn->prepare("SELECT * FROM patients WHERE patient_id = ?");
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();
$patient = $result->fetch_assoc();
$stmt->close();

if(!$patient) {
    echo "<div class='alert alert-danger'>Patient not found.</div>";
    exit();
}

// Fetch cities for dropdown
$cities_result = $conn->query("SELECT * FROM cities");

// Handle form submission
if(isset($_POST['submit'])) {
    $patient_name = trim($_POST['patient_name']);
    $date_of_birth = $_POST['date_of_birth'];
    $gender = $_POST['gender'];
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $city_id = intval($_POST['city_id']);

    if(empty($patient_name) || empty($date_of_birth) || empty($gender) || empty($city_id)) {
        echo "<div class='alert alert-danger'>Name, Date of Birth, Gender, and City are required.</div>";
    } else {
        $stmt = $conn->prepare("
            UPDATE patients 
            SET patient_name = ?, date_of_birth = ?, gender = ?, email = ?, phone = ?, city_id = ?
            WHERE patient_id = ?
        ");
        $stmt->bind_param("ssssssi", $patient_name, $date_of_birth, $gender, $email, $phone, $city_id, $patient_id);

        if($stmt->execute()) {
            $stmt->close();
            header("Location: patients.php"); // Redirect to patients list
            exit();
        } else {
            echo "<div class='alert alert-danger'>Error updating patient: ".$conn->error."</div>";
        }
    }
}
?>

<div class="container mt-4">
    <h1>Edit Patient</h1>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="patient_name" class="form-control" value="<?= htmlspecialchars($patient['patient_name']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Date of Birth</label>
            <input type="date" name="date_of_birth" class="form-control" value="<?= $patient['date_of_birth'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-select" required>
                <option value="">Select Gender</option>
                <option value="Male" <?= $patient['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                <option value="Female" <?= $patient['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
                <option value="Other" <?= $patient['gender'] == 'Other' ? 'selected' : '' ?>>Other</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($patient['email']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($patient['phone']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">City</label>
            <select name="city_id" class="form-select" required>
                <option value="">Select City</option>
                <?php while($city = $cities_result->fetch_assoc()): ?>
                    <option value="<?= $city['city_id'] ?>" <?= $city['city_id'] == $patient['city_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($city['city_name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <button type="submit" name="submit" class="btn btn-success">Update Patient</button>
    </form>
</div>

<?php include __DIR__ . '/admin.footer.php'; ?>
