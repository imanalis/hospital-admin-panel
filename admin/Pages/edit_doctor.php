<?php
require_once __DIR__ . '/../Includes/db.php';
include __DIR__ . '/admin.header.php';

// Get doctor ID from URL
if(!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: doctors.php");
    exit();
}

$doctor_id = intval($_GET['id']);

// Fetch cities for dropdown
$cities_result = $conn->query("SELECT * FROM cities");

// Fetch existing doctor data
$stmt = $conn->prepare("SELECT * FROM doctors WHERE doctor_id = ?");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0) {
    echo "<div class='alert alert-danger'>Doctor not found!</div>";
    include __DIR__ . '/admin.footer.php';
    exit();
}

$doctor = $result->fetch_assoc();
$stmt->close();

// Handle form submission
if(isset($_POST['submit'])) {
    $doctor_name = trim($_POST['doctor_name']);
    $about = trim($_POST['about']);
    $specialization = trim($_POST['specialization']);
    $qualification = trim($_POST['qualification']);
    $experience_years = intval($_POST['experience_years']);
    $clinic_address = trim($_POST['clinic_address']);
    $city_id = intval($_POST['city_id']);
    $specialty = trim($_POST['specialty']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);

    // Basic validation
    if(empty($doctor_name) || empty($email) || empty($phone) || empty($city_id)) {
        echo "<div class='alert alert-danger'>Doctor name, email, phone, and city are required.</div>";
    } else {
        // Update doctor in database
        $stmt_update = $conn->prepare("UPDATE doctors SET 
            doctor_name=?, about=?, specialization=?, qualification=?, experience_years=?, clinic_address=?, city_id=?, email=?, specialty=?, phone=? 
            WHERE doctor_id=?"
        );

        $stmt_update->bind_param(
            "ssssisssssi",
            $doctor_name,
            $about,
            $specialization,
            $qualification,
            $experience_years,
            $clinic_address,
            $city_id,
            $email,
            $specialty,
            $phone,
            $doctor_id
        );

        if($stmt_update->execute()) {
            $stmt_update->close();
            header("Location: doctors.php"); // redirect after success
            exit();
        } else {
            echo "<div class='alert alert-danger'>Error updating doctor: ".$conn->error."</div>";
        }
    }
}
?>

<div class="container mt-4">
    <h1>Edit Doctor</h1>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Doctor Name</label>
            <input type="text" name="doctor_name" class="form-control" value="<?= htmlspecialchars($doctor['doctor_name']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">About</label>
            <textarea name="about" class="form-control" rows="3"><?= htmlspecialchars($doctor['about']) ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Specialization</label>
            <input type="text" name="specialization" class="form-control" value="<?= htmlspecialchars($doctor['specialization']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Qualification</label>
            <input type="text" name="qualification" class="form-control" value="<?= htmlspecialchars($doctor['qualification']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Years of Experience</label>
            <input type="number" name="experience_years" class="form-control" value="<?= htmlspecialchars($doctor['experience_years']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Clinic Address</label>
            <input type="text" name="clinic_address" class="form-control" value="<?= htmlspecialchars($doctor['clinic_address']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">City</label>
            <select name="city_id" class="form-select" required>
                <option value="">Select City</option>
                <?php while($city = $cities_result->fetch_assoc()): ?>
                    <option value="<?= $city['city_id'] ?>" <?= ($doctor['city_id']==$city['city_id']) ? 'selected' : '' ?>><?= $city['city_name'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($doctor['email']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Specialty</label>
            <input type="text" name="specialty" class="form-control" value="<?= htmlspecialchars($doctor['specialty']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($doctor['phone']) ?>" required>
        </div>

        <button type="submit" name="submit" class="btn btn-primary">Update Doctor</button>
    </form>
</div>

<?php include __DIR__ . '/admin.footer.php'; ?>
