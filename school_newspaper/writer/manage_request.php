<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'writer') {
    header("Location: ../auth/login.php");
    exit();
}

if (!isset($_GET['id']) || !isset($_GET['action'])) {
    header("Location: index_writer.php");
    exit();
}

$request_id = $_GET['id'];
$action = $_GET['action'];
$current_user_id = $_SESSION['user_id'];

// Get request details
$stmt = $conn->prepare("SELECT er.requester_id, er.article_id, a.title AS article_title FROM edit_requests er JOIN articles a ON er.article_id = a.id WHERE er.id = ? AND a.author_id = ?");
$stmt->bind_param("ii", $request_id, $current_user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $request = $result->fetch_assoc();
    $requester_id = $request['requester_id'];
    $article_id = $request['article_id'];
    $article_title = $request['article_title'];

    if ($action == 'approve') {
        // Update request status
        $update_stmt = $conn->prepare("UPDATE edit_requests SET status = 'approved' WHERE id = ?");
        $update_stmt->bind_param("i", $request_id);
        $update_stmt->execute();
        $update_stmt->close();

        // Add to shared_articles
        $share_stmt = $conn->prepare("INSERT INTO shared_articles (article_id, user_id) VALUES (?, ?)");
        $share_stmt->bind_param("ii", $article_id, $requester_id);
        $share_stmt->execute();
        $share_stmt->close();

        // Notify requester
        $message = "Your request to edit '" . htmlspecialchars($article_title) . "' has been approved.";
        $notify_stmt = $conn->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
        $notify_stmt->bind_param("is", $requester_id, $message);
        $notify_stmt->execute();
        $notify_stmt->close();

    } elseif ($action == 'reject') {
        // Update request status
        $update_stmt = $conn->prepare("UPDATE edit_requests SET status = 'rejected' WHERE id = ?");
        $update_stmt->bind_param("i", $request_id);
        $update_stmt->execute();
        $update_stmt->close();

        // Notify requester
        $message = "Your request to edit '" . htmlspecialchars($article_title) . "' has been rejected.";
        $notify_stmt = $conn->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
        $notify_stmt->bind_param("is", $requester_id, $message);
        $notify_stmt->execute();
        $notify_stmt->close();
    }
}

$stmt->close();
$conn->close();

header("Location: index_writer.php");
exit();
?>
