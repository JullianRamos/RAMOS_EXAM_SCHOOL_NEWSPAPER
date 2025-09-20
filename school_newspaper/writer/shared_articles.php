<?php
session_start();
include '../includes/header.php';
include '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'writer') {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$result = $conn->query("SELECT a.id, a.title, u.username AS author_name FROM shared_articles sa JOIN articles a ON sa.article_id = a.id JOIN users u ON a.author_id = u.id WHERE sa.user_id = $user_id");

?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Shared Articles</h1>
        <a href="index_writer.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>

    <div class="card">
        <div class="card-header">
            <h4>Articles You Can Edit</h4>
        </div>
        <div class="card-body">
            <ul class="list-group list-group-flush">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <h5><?php echo htmlspecialchars($row['title']); ?></h5>
                            <small class="text-muted">By <?php echo htmlspecialchars($row['author_name']); ?></small>
                        </div>
                        <div>
                            <a href="../articles/article_view.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm">View</a>
                            <a href="../articles/edit_article.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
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
