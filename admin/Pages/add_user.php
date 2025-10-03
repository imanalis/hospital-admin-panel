<?php
require_once __DIR__ . '/../Includes/db.php';
include __DIR__ . '/admin.header.php';

if(isset($_POST['submit'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];

    // Basic validation
    if(empty($username) || empty($password) || empty($role)) {
        echo "<div class='alert alert-danger'>Username, password, and role are required.</div>";
    } else {
        // Check if username already exists
        $check = $conn->prepare("SELECT user_id FROM users WHERE username = ?");
        $check->bind_param("s", $username);
        $check->execute();
        $check->store_result();

        if($check->num_rows > 0){
            echo "<div class='alert alert-danger'>Username already exists. Please choose another.</div>";
            $check->close();
        } else {
            $check->close();

            // Hash the password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert new user
            $stmt = $conn->prepare("INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $username, $hashed_password, $email, $role);

            if($stmt->execute()) {
                $stmt->close();
                header("Location: users.php"); // Redirect to users list
                exit();
            } else {
                echo "<div class='alert alert-danger'>Error adding user: ".$conn->error."</div>";
            }
        }
    }
}
?>

<div class="container mt-4">
    <h1>Add New User</h1>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="role" class="form-select" required>
                <option value="">Select Role</option>
                <option value="Administrator">Administrator</option>
                <option value="Doctor">Doctor</option>
                <option value="Patient">Patient</option>
            </select>
        </div>
        <button type="submit" name="submit" class="btn btn-success">Add User</button>
    </form>
</div>

<?php include __DIR__ . '/admin.footer.php'; ?>
