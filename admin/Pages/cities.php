<?php
// Include database connection
require_once __DIR__ . '/../Includes/db.php';
include __DIR__ . '/admin.header.php';

// Handle Add City
if(isset($_POST['add_submit'])) {
    $city_name = trim($_POST['city_name']);

    if(empty($city_name)) {
        echo "<div class='alert alert-danger'>City name is required.</div>";
    } else {
        $stmt = $conn->prepare("INSERT INTO cities (city_name) VALUES (?)");
        $stmt->bind_param("s", $city_name);

        if($stmt->execute()) {
            $stmt->close();
            echo "<div class='alert alert-success'>City added successfully.</div>";
        } else {
            echo "<div class='alert alert-danger'>Error adding city: ".$conn->error."</div>";
        }
    }
}

// Handle Delete City
if(isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM cities WHERE city_id = ?");
    $stmt->bind_param("i", $delete_id);

    if($stmt->execute()) {
        $stmt->close();
        echo "<div class='alert alert-success'>City deleted successfully.</div>";
    } else {
        echo "<div class='alert alert-danger'>Error deleting city: ".$conn->error."</div>";
    }
}

// Fetch all cities
$cities_result = $conn->query("SELECT * FROM cities ORDER BY city_name ASC");
?>

<div class="container mt-4">
    <h1>Manage Cities</h1>

    <!-- Add City Form -->
    <form method="POST" class="mb-4">
        <div class="mb-3">
            <label class="form-label">City Name</label>
            <input type="text" name="city_name" class="form-control" required>
        </div>
        <button type="submit" name="add_submit" class="btn btn-success">Add City</button>
    </form>

    <!-- Cities Table -->
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>City Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($city = $cities_result->fetch_assoc()): ?>
            <tr>
                <td><?= $city['city_id'] ?></td>
                <td><?= htmlspecialchars($city['city_name']) ?></td>
                <td>
                    <a href="?delete_id=<?= $city['city_id'] ?>" onclick="return confirm('Are you sure you want to delete this city?');" class="btn btn-sm btn-danger">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/admin.footer.php'; ?>
