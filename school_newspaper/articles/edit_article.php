<?php
session_start();
include '../includes/header.php';
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: ../index.php");
    exit();
}

$article_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Check if the user is an admin
$is_admin = ($_SESSION['role'] === 'admin');

// Check if the user has permission to edit this article
$stmt = $conn->prepare("SELECT a.* 
                      FROM articles a 
                      LEFT JOIN shared_articles sa ON a.id = sa.article_id 
                      LEFT JOIN edit_requests er ON (a.id = er.article_id AND er.requester_id = ?)
                      WHERE a.id = ? 
                      AND (a.author_id = ? 
                           OR (sa.user_id = ? AND (er.status = 'approved' OR er.status IS NULL))
                           OR ? = 1)
                      GROUP BY a.id");
$stmt->bind_param("iiiii", $user_id, $article_id, $user_id, $user_id, $is_admin);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $article = $result->fetch_assoc();
} else {
    // Debug information (you can remove this after testing)
    $debug_info = [
        'user_id' => $user_id,
        'article_id' => $article_id,
        'is_admin' => $is_admin,
        'error' => $conn->error
    ];
    // For debugging only - remove in production
    // die("<pre>" . print_r($debug_info, true) . "</pre>");
    
    die("<div class='container mt-5'><div class='alert alert-danger'>You do not have permission to edit this article. Please make sure your edit request has been approved. <a href='../index.php' class='alert-link'>Return to homepage</a></div></div>");
}

$stmt->close();
// Fetch categories for the dropdown
$cat_result = $conn->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $cat_result->fetch_all(MYSQLI_ASSOC);
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h2>Edit Article</h2>
                </div>
                <div class="card-body">
                    <form action="edit_article_process.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="article_id" value="<?php echo $article['id']; ?>">
                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($article['title']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="content" class="form-label">Content</label>
                            <textarea class="form-control" id="content" name="content" rows="10" required><?php echo htmlspecialchars($article['content']); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="article_image" class="form-label">Article Image (optional)</label>
                            <input type="file" class="form-control" id="article_image" name="article_image">
                            <small class="text-muted">Current image: <?php echo htmlspecialchars($article['article_image']); ?></small>
                        </div>
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Category</label>
                            <select class="form-control" id="category_id" name="category_id" required>
                                <option value="">Select a category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>" <?= ($article['category_id'] == $cat['id']) ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Update Article</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
$conn->close();
include '../includes/footer.php'; 
?>
