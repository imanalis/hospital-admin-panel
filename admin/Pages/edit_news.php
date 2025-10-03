<?php
require_once __DIR__ . '/../Includes/db.php';
include __DIR__ . '/admin.header.php';

// Get news ID from URL or POST
if(isset($_GET['id'])){
    $news_id = intval($_GET['id']);
} elseif(isset($_POST['news_id'])){
    $news_id = intval($_POST['news_id']);
} else {
    header("Location: news.php");
    exit();
}

// Handle form submission
if(isset($_POST['update_submit'])){
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if(empty($title) || empty($content)){
        echo "<div class='alert alert-danger'>Title and Content are required.</div>";
    } else {
        $stmt = $conn->prepare("UPDATE medical_news SET title = ?, content = ? WHERE news_id = ?");
        $stmt->bind_param("ssi", $title, $content, $news_id);
        if($stmt->execute()){
            $stmt->close();
            header("Location: news.php?updated=1");
            exit();
        } else {
            echo "<div class='alert alert-danger'>Error updating news: ".$conn->error."</div>";
        }
    }
}

// Fetch existing news
$stmt = $conn->prepare("SELECT * FROM medical_news WHERE news_id = ?");
$stmt->bind_param("i", $news_id);
$stmt->execute();
$result = $stmt->get_result();
$news = $result->fetch_assoc();
$stmt->close();

if(!$news){
    echo "<div class='alert alert-danger'>News not found.</div>";
    exit();
}
?>

<div class="container mt-4">
    <h1>Edit News</h1>

    <form method="POST" action="">
        <input type="hidden" name="news_id" value="<?= $news_id ?>">

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($news['title']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea name="content" class="form-control" rows="5" required><?= htmlspecialchars($news['content']) ?></textarea>
        </div>
        <button type="submit" name="update_submit" class="btn btn-primary">Update News</button>
        <a href="news.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php include __DIR__ . '/admin.footer.php'; ?>
