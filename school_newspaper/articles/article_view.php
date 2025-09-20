<?php
session_start();
include '../includes/header.php';
include '../includes/db.php';

if (!isset($_GET['id'])) {
    header("Location: ../index.php");
    exit();
}

$article_id = $_GET['id'];
$stmt = $conn->prepare("SELECT a.title, a.content, a.article_image, u.username AS author_name FROM articles a JOIN users u ON a.author_id = u.id WHERE a.id = ?");
$stmt->bind_param("i", $article_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $article = $result->fetch_assoc();
} else {
    echo "Article not found.";
    exit();
}

$stmt->close();
$conn->close();
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h1><?php echo htmlspecialchars($article['title']); ?></h1>
            <p class="text-muted">By <?php echo htmlspecialchars($article['author_name']); ?></p>
            <hr>
            <?php if ($article['article_image']): ?>
                <img src="../uploads/articles/<?php echo htmlspecialchars($article['article_image']); ?>" class="img-fluid mb-4" alt="Article Image">
            <?php endif; ?>
            <div>
                <?php echo nl2br(htmlspecialchars($article['content'])); ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
