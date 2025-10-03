<?php
require_once __DIR__ . '/../Includes/db.php';

if(!isset($_GET['id'])) {
    header("Location: users.php");
    exit();
}

$user_id = intval($_GET['id']);

// Optional: Prevent deleting the currently logged-in admin
// session_start();
// if($_SESSION['user_id'] == $user_id) {
//     echo "<div class='alert alert-danger'>You cannot delete your own account.</div>";
//     exit();
// }

// Optional: Check for foreign key dependencies (like doctors or patients linked to this user)
// You may need to delete those first or prevent deletion

$stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);

if($stmt->execute()) {
    $stmt->close();
    header("Location: users.php");
    exit();
} else {
    echo "<div class='alert alert-danger'>Error deleting user: ".$conn->error."</div>";
}
?>
