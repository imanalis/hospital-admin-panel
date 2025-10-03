<?php
require_once __DIR__ . '/../Includes/db.php';
include __DIR__ . '/admin.header.php';

if(!isset($_GET['id'])) {
    header("Location: users.php");
    exit();
}

$user_id = intval($_GET['id']);

// Fetch user data
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if(!$user) {
    echo "<div class='alert alert-danger'>User not found.</div>";
    exit();
}

// Handle form submission
if(isset($_POST['submit'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    $password = trim($_POST['password']); // Optional

    // Basic validation
    if(empty($username) || empty($role)) {
        echo "<div class='alert alert-danger'>Username and role are required.</div>";
    } else {
        // Check if username is already taken by another user
        $check = $conn->prepare("SELECT user_id FROM users WHERE username = ? AND user_id != ?");
        $check->bind_param("si", $username, $user_id);
        $check->execute();
        $check->store_result();

        if($check->num_rows > 0){
            echo "<div class='alert alert-danger'>Username already exists. Please choose another.</div>";
            $check->close();
        } else {
            $check->close();

            // Build SQL dynamically depending on whether password is updated
            if(!empty($password)){
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET username = ?, password = ?, email = ?, role = ? WHERE user_id = ?");
                $stmt->bind_param("ssssi", $username, $hashed_password, $email, $role, $user_id);
            } else {
                $stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, role = ? WHERE user_id = ?");
                $stmt->bind_param("sssi", $username, $email, $role, $user_id);
            }

            if($stmt->execute()){
                $stmt->close();
                header("Location: users.php");
                exit();
            } else {
                echo "<div class='alert alert-danger'>Error updating user: ".$conn->error."</div>";
            }
        }
    }
}
?>

<div class="container mt-4">
    <h1>Edit User</h1>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password (leave blank to keep current)</label>
            <input type="password" name="password" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="role" class="form-select" required>
                <option value="">Select Role</option>
                <option value="Administrator" <?= $user['role'] == 'Administrator' ? 'selected' : '' ?>>Administrator</option>
                <option value="Doctor" <?= $user['role'] == 'Doctor' ? 'selected' : '' ?>>Doctor</option>
                <option value="Patient" <?= $user['role'] == 'Patient' ? 'selected' : '' ?>>Patient</option>
            </select>
        </div>
        <button type="submit" name="submit" class="btn btn-success">Update User</button>
    </form>
</div>

<?php include __DIR__ . '/admin.footer.php'; ?>
