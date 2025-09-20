<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $article_id = $_POST['article_id'];
    $title = $_POST['title'];
    $content = $_POST['content'];
    $user_id = $_SESSION['user_id'];
    $category_id = isset($_POST['category_id']) ? intval($_POST['category_id']) : null;

    // Check if the user is an admin
    $is_admin = ($_SESSION['role'] === 'admin');

    // Check if the user has permission to edit this article
    $stmt = $conn->prepare("SELECT a.* 
                          FROM articles a 
                          LEFT JOIN shared_articles sa ON a.id = sa.article_id 
                          LEFT JOIN edit_requests er ON (a.id = er.article_id AND er.requester_id = ?)
                          WHERE a.id = ? 
                          AND (a.author_id = ? 
                               OR (sa.user_id = ? AND er.status = 'approved')
                               OR ? = 1)
                          GROUP BY a.id");
    $stmt->bind_param("iiiii", $user_id, $article_id, $user_id, $user_id, $is_admin);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        // Handle file upload if a new image is provided
        if (isset($_FILES['article_image']) && $_FILES['article_image']['error'] == 0) {
            $target_dir = "../uploads/articles/";
            $target_file = $target_dir . basename($_FILES["article_image"]["name"]);
            $article_image = basename($_FILES["article_image"]["name"]);
            move_uploaded_file($_FILES["article_image"]["tmp_name"], $target_file);

            $update_stmt = $conn->prepare("UPDATE articles SET title = ?, content = ?, article_image = ?, category_id = ? WHERE id = ?");
            $update_stmt->bind_param("sssii", $title, $content, $article_image, $category_id, $article_id);
        } else {
            $update_stmt = $conn->prepare("UPDATE articles SET title = ?, content = ?, category_id = ? WHERE id = ?");
            $update_stmt->bind_param("ssii", $title, $content, $category_id, $article_id);
        }

        if ($update_stmt->execute()) {
            header("Location: article_view.php?id=" . $article_id);
            exit();
        } else {
            echo "Error updating article: " . $update_stmt->error;
        }
        $update_stmt->close();
    } else {
        echo "You do not have permission to edit this article.";
    }

    $stmt->close();
    $conn->close();
}
?>
