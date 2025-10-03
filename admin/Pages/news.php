<?php
require_once __DIR__ . '/../Includes/db.php';
include __DIR__ . '/admin.header.php';

// Handle Add News
if(isset($_POST['add_submit'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $publish_date = date('Y-m-d H:i:s');

    if(empty($title) || empty($content)) {
        echo "<div class='alert alert-danger'>Title and Content are required.</div>";
    } else {
        $stmt = $conn->prepare("INSERT INTO medical_news (title, content, publish_date) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $title, $content, $publish_date);
        if($stmt->execute()) {
            $stmt->close();
            header("Location: medical_news.php");
            exit();
        } else {
            echo "<div class='alert alert-danger'>Error adding news: ".$conn->error."</div>";
        }
    }
}

// Fetch all news
$news_result = $conn->query("SELECT * FROM medical_news ORDER BY publish_date DESC");
?>

<div class="container mt-4">
    <h1>Medical News</h1>

    <!-- Add News Form -->
    <form method="POST" class="mb-4">
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea name="content" class="form-control" rows="5" required></textarea>
        </div>
        <button type="submit" name="add_submit" class="btn btn-success">Add News</button>
    </form>

    <!-- News Table -->
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Publish Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($news = $news_result->fetch_assoc()): ?>
            <tr>
                <td><?= $news['news_id'] ?></td>
                <td><?= htmlspecialchars($news['title']) ?></td>
                <td><?= $news['publish_date'] ?></td>
                <td>
                    <a href="edit_news.php?id=<?= $news['news_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="delete_news.php?id=<?= $news['news_id'] ?>" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/admin.footer.php'; ?>
