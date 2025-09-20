<?php
session_start();
require_once 'includes/db.php';
include 'includes/header.php';

// Fetch all published articles with author usernames
$sql = "SELECT a.*, u.username as author_name 
        FROM articles a 
        JOIN users u ON a.author_id = u.id 
        ORDER BY a.created_at DESC";
$result = $conn->query($sql);
?>

<div class="container mt-4">
    <!-- Welcome Section -->
    <div class="p-5 mb-4 bg-light rounded-3">
        <div class="container-fluid py-5 text-center">
            <h1 class="display-5 fw-bold">Welcome to the School Newspaper</h1>
            <p class="fs-4">Your one-stop place for all the latest news, events, and stories from around the school.</p>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <p class="fs-5">Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>! Welcome back to your school newspaper.</p>
                <?php 
                    $dashboard_link = $_SESSION['role'] == 'admin' ? 'admin/index_admin.php' : 'writer/index_writer.php';
                ?>
                <a href="<?php echo $dashboard_link; ?>" class="btn btn-primary">
                    <i class="bi bi-speedometer2"></i> Go to Dashboard
                </a>
            <?php else: ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Articles Section -->
    <div class="row row-cols-1 row-cols-md-2 g-4">
        <?php if ($result->num_rows > 0): ?>
            <?php while($article = $result->fetch_assoc()): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <?php if (!empty($article['article_image'])): ?>
                            <img src="uploads/articles/<?php echo htmlspecialchars($article['article_image']); ?>" 
                                 class="card-img-top" 
                                 alt="<?php echo htmlspecialchars($article['title']); ?>"
                                 style="height: 200px; object-fit: cover;">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($article['title']); ?></h5>
                            <p class="card-text">
                                <?php 
                                    // Limit preview text to 150 characters
                                    $preview = strip_tags($article['content']);
                                    if (strlen($preview) > 150) {
                                        $preview = substr($preview, 0, 150) . '...';
                                    }
                                    echo htmlspecialchars($preview);
                                ?>
                            </p>
                            <a href="article.php?id=<?php echo $article['id']; ?>" class="btn btn-outline-primary">Read More</a>
                        </div>
                        <div class="card-footer bg-transparent">
                            <small class="text-muted">
                                Posted by <?php echo htmlspecialchars($article['author_name']); ?> 
                                on <?php echo date('F j, Y', strtotime($article['created_at'])); ?>
                            </small>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info" role="alert">
                    No articles have been posted yet. Check back later!
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
include 'includes/footer.php';
?>
