<?php
require_once __DIR__ . '/../Includes/db.php';
include __DIR__ . '/admin.header.php';

// Fetch cities for dropdown
$cities_result = $conn->query("SELECT * FROM cities");

// Handle form submission
if(isset($_POST['submit'])) {

    // Sanitize and trim inputs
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
        // Insert into doctors table
        $stmt = $conn->prepare("INSERT INTO doctors 
            (doctor_name, about, specialization, qualification, experience_years, clinic_address, city_id, email, specialty, phone)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssssisssss",
            $doctor_name,
            $about,
            $specialization,
            $qualification,
            $experience_years,
            $clinic_address,
            $city_id,
            $email,
            $specialty,
            $phone
        );

        if($stmt->execute()) {
            $stmt->close();
            header("Location: doctors.php"); // redirect after success
            exit();
        } else {
            echo "<div class='alert alert-danger'>Error adding doctor: ".$conn->error."</div>";
        }
    }
}
?>

<div class="container mt-4">
    <h1>Add New Doctor</h1>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Doctor Name</label>
            <input type="text" name="doctor_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">About</label>
            <textarea name="about" class="form-control" rows="3"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Specialization</label>
            <input type="text" name="specialization" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Qualification</label>
            <input type="text" name="qualification" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Years of Experience</label>
            <input type="number" name="experience_years" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Clinic Address</label>
            <input type="text" name="clinic_address" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">City</label>
            <select name="city_id" class="form-select" required>
                <option value="">Select City</option>
                <?php while($city = $cities_result->fetch_assoc()): ?>
                    <option value="<?= $city['city_id'] ?>"><?= $city['city_name'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Specialty</label>
            <input type="text" name="specialty" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" required>
        </div>

        <button type="submit" name="submit" class="btn btn-success">Add Doctor</button>
    </form>
</div>

<?php include __DIR__ . '/admin.footer.php'; ?>
