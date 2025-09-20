<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $author_id = $_SESSION['user_id'];
    $category_id = isset($_POST['category_id']) ? intval($_POST['category_id']) : null;

    // Handle file upload
    $target_dir = "../uploads/articles/";
    $target_file = $target_dir . basename($_FILES["article_image"]["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if image file is a actual image or fake image
    $check = getimagesize($_FILES["article_image"]["tmp_name"]);
    if ($check === false) {
        die("File is not an image.");
    }

    // Check file size (5MB limit)
    if ($_FILES["article_image"]["size"] > 5000000) {
        die("Sorry, your file is too large.");
    }

    // Allow certain file formats
    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
        die("Sorry, only JPG, JPEG, PNG & GIF files are allowed.");
    }

    if (move_uploaded_file($_FILES["article_image"]["tmp_name"], $target_file)) {
        $article_image = basename($_FILES["article_image"]["name"]);

        $stmt = $conn->prepare("INSERT INTO articles (title, content, author_id, category_id, article_image) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiss", $title, $content, $author_id, $category_id, $article_image);

        if ($stmt->execute()) {
            if ($_SESSION['role'] == 'admin') {
                header("Location: ../admin/index_admin.php");
            } else {
                header("Location: ../writer/index_writer.php");
            }
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Sorry, there was an error uploading your file.";
    }

    $conn->close();
}
?>
