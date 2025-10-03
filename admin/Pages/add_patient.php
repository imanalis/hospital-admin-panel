<?php
require_once __DIR__ . '/../Includes/db.php';
include __DIR__ . '/admin.header.php';

// Fetch cities for dropdown
$cities_result = $conn->query("SELECT * FROM cities");

if(isset($_POST['submit'])) {
    $patient_name = trim($_POST['patient_name']);
    $date_of_birth = $_POST['date_of_birth'];
    $gender = $_POST['gender'];
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $city_id = intval($_POST['city_id']);

    // Validate required fields
    if(empty($patient_name) || empty($date_of_birth) || empty($gender) || empty($city_id)) {
        echo "<div class='alert alert-danger'>Name, Date of Birth, Gender, and City are required.</div>";
    } else {
        // Prepare insert statement
        $stmt = $conn->prepare("
            INSERT INTO patients 
            (patient_name, date_of_birth, gender, email, phone, city_id) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("sssssi", $patient_name, $date_of_birth, $gender, $email, $phone, $city_id);

        if($stmt->execute()) {
            $stmt->close();
            header("Location: patients.php"); // Redirect to patients list after adding
            exit();
        } else {
            echo "<div class='alert alert-danger'>Error adding patient: ".$conn->error."</div>";
        }
    }
}
?>

<div class="container mt-4">
    <h1>Add New Patient</h1>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="patient_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Date of Birth</label>
            <input type="date" name="date_of_birth" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-select" required>
                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">City</label>
            <select name="city_id" class="form-select" required>
                <option value="">Select City</option>
                <?php while($city = $cities_result->fetch_assoc()): ?>
                    <option value="<?= $city['city_id'] ?>"><?= htmlspecialchars($city['city_name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <button type="submit" name="submit" class="btn btn-success">Add Patient</button>
    </form>
</div>

<?php include __DIR__ . '/admin.footer.php'; ?>
