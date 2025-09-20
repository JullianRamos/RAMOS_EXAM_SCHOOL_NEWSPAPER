<?php
session_start();
include '../includes/header.php';
include '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$result = $conn->query("SELECT a.id, a.title, u.username AS author_name, a.created_at FROM articles a JOIN users u ON a.author_id = u.id ORDER BY a.created_at DESC");
?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Admin Dashboard</h1>
        <a href="categories.php" class="btn btn-info me-2">Manage Categories</a>
        <a href="../auth/logout.php" class="btn btn-secondary">Logout</a>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>All Articles</h4>
            <a href="../articles/submit_article.php" class="btn btn-primary">Submit New Article</a>
        </div>
        <div class="card-body">
            <ul class="list-group list-group-flush">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <h5><?php echo htmlspecialchars($row['title']); ?></h5>
                            <small class="text-muted">By <?php echo htmlspecialchars($row['author_name']); ?> on <?php echo date('F j, Y', strtotime($row['created_at'])); ?></small>
                        </div>
                        <div class="btn-group" role="group">
                            <a href="../article.php?id=<?php echo $row['id']; ?>" 
                               class="btn btn-outline-primary btn-sm"
                               title="View Article">
                                <i class="bi bi-eye"></i> View
                            </a>
                            <a href="../articles/edit_article.php?id=<?php echo $row['id']; ?>" 
                               class="btn btn-outline-secondary btn-sm"
                               title="Edit Article">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <a href="delete_article.php?id=<?php echo $row['id']; ?>" 
                               class="btn btn-outline-danger btn-sm"
                               title="Delete Article"
                               onclick="return confirm('Are you sure you want to delete this article?')">
                                <i class="bi bi-trash"></i> Delete
                            </a>
                        </div>
                    </li>
                <?php endwhile; ?>
            </ul>
        </div>
    </div>
</div>

<?php
$conn->close();
include '../includes/footer.php';
?>
