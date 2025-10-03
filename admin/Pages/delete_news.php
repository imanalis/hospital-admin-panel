<?php
require_once __DIR__ . '/../Includes/db.php';

// Make sure the ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: news.php");
    exit();
}

$news_id = intval($_GET['id']);

// Delete news
$stmt = $conn->prepare("DELETE FROM medical_news WHERE news_id = ?");
$stmt->bind_param("i", $news_id);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: news.php"); // redirect after deletion
    exit();
} else {
    echo "<div class='alert alert-danger'>Error deleting news: " . $conn->error . "</div>";
}
?>
