<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: index_admin.php");
    exit();
}

$article_id = $_GET['id'];

// First, get the author_id and title of the article to be deleted for the notification
$stmt = $conn->prepare("SELECT author_id, title FROM articles WHERE id = ?");
$stmt->bind_param("i", $article_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows == 1) {
    $article = $result->fetch_assoc();
    $author_id = $article['author_id'];
    $article_title = $article['title'];

    // Delete the article
    $delete_stmt = $conn->prepare("DELETE FROM articles WHERE id = ?");
    $delete_stmt->bind_param("i", $article_id);
    if ($delete_stmt->execute()) {
        // Insert a notification for the author
        $message = "Your article '" . htmlspecialchars($article_title) . "' has been deleted by an admin.";
        $notify_stmt = $conn->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
        $notify_stmt->bind_param("is", $author_id, $message);
        $notify_stmt->execute();
        $notify_stmt->close();
    }
    $delete_stmt->close();
}

$stmt->close();
$conn->close();

header("Location: index_admin.php");
exit();
?>
