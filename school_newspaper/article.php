<?php
session_start();
require_once 'includes/db.php';
include 'includes/header.php';

// Check if article ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$article_id = intval($_GET['id']);

// Fetch the article with author information
$sql = "SELECT a.*, u.username as author_name 
        FROM articles a 
        JOIN users u ON a.author_id = u.id 
        WHERE a.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $article_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // No article found
    echo "<div class='alert alert-danger'>Article not found.</div>";
    include 'includes/footer.php';
    exit();
}

$article = $result->fetch_assoc();
?>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <!-- Article Header -->
            <div class="text-center mb-4">
                <h1 class="display-4 fw-bold"><?php echo htmlspecialchars($article['title']); ?></h1>
                <p class="text-muted fs-5">
                    By <?php echo htmlspecialchars($article['author_name']); ?> | 
                    Published on <?php echo date('F j, Y', strtotime($article['created_at'])); ?>
                </p>
            </div>

            <!-- Article Image -->
            <?php if (!empty($article['article_image'])): ?>
                <div class="text-center mb-4">
                    <img src="uploads/articles/<?php echo htmlspecialchars($article['article_image']); ?>" 
                         class="img-fluid rounded shadow-sm" 
                         alt="<?php echo htmlspecialchars($article['title']); ?>"
                         style="max-height: 450px;">
                </div>
            <?php endif; ?>

            <!-- Article Content -->
            <div class="article-content fs-5">
                <?php 
                    // nl2br function converts newlines to <br> tags for proper paragraph display
                    echo nl2br(htmlspecialchars($article['content'])); 
                ?>
            </div>
        </div>
    </div>
</div>

<?php
include 'includes/footer.php';
$stmt->close();
$conn->close();
?>
