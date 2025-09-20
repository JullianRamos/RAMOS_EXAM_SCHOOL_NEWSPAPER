<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'writer') {
    header("Location: ../auth/login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: index_writer.php");
    exit();
}

$article_id = $_GET['id'];
$requester_id = $_SESSION['user_id'];

// Get the author_id and title of the article for the notification
$stmt = $conn->prepare("SELECT author_id, title FROM articles WHERE id = ?");
$stmt->bind_param("i", $article_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $article = $result->fetch_assoc();
    $author_id = $article['author_id'];
    $article_title = $article['title'];

    // Insert into edit_requests
    $insert_stmt = $conn->prepare("INSERT INTO edit_requests (article_id, requester_id) VALUES (?, ?)");
    $insert_stmt->bind_param("ii", $article_id, $requester_id);
    if ($insert_stmt->execute()) {
        // Create a notification for the author
        $requester_username = $_SESSION['username'];
        $message = htmlspecialchars($requester_username) . " has requested edit access for your article '" . htmlspecialchars($article_title) . "'.";
        $notify_stmt = $conn->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
        $notify_stmt->bind_param("is", $author_id, $message);
        $notify_stmt->execute();
        $notify_stmt->close();
    }
    $insert_stmt->close();
}

$stmt->close();
$conn->close();

header("Location: index_writer.php");
exit();
?>
