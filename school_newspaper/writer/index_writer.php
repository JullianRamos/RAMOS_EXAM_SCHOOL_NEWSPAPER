<?php
session_start();
include '../includes/header.php';
include '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'writer') {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch articles written by the current user
$my_articles_result = $conn->query("SELECT id, title, created_at FROM articles WHERE author_id = $user_id ORDER BY created_at DESC");

// Fetch all articles for the 'request edit access' section
$all_articles_result = $conn->query("SELECT a.id, a.title, u.username AS author_name FROM articles a JOIN users u ON a.author_id = u.id ORDER BY a.created_at DESC");

// Fetch pending edit requests for the current user's articles
$edit_requests_result = $conn->query("SELECT er.id, a.title AS article_title, u.username AS requester_name FROM edit_requests er JOIN articles a ON er.article_id = a.id JOIN users u ON er.requester_id = u.id WHERE a.author_id = $user_id AND er.status = 'pending'");


?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Writer Dashboard</h1>
        <div>
            <a href="shared_articles.php" class="btn btn-info">Shared Articles</a>
            <a href="../auth/logout.php" class="btn btn-secondary">Logout</a>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>My Articles</h4>
            <a href="../articles/submit_article.php" class="btn btn-primary">Submit New Article</a>
        </div>
        <div class="card-body">
            <ul class="list-group list-group-flush">
                <?php while ($row = $my_articles_result->fetch_assoc()): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <h5><?php echo htmlspecialchars($row['title']); ?></h5>
                            <small class="text-muted">Published on <?php echo date('F j, Y', strtotime($row['created_at'])); ?></small>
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

    <div class="card mb-4">
        <div class="card-header">
            <h4>Manage Edit Requests</h4>
        </div>
        <div class="card-body">
            <ul class="list-group list-group-flush">
                <?php while ($row = $edit_requests_result->fetch_assoc()): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <p><b><?php echo htmlspecialchars($row['requester_name']); ?></b> has requested to edit your article: <b><?php echo htmlspecialchars($row['article_title']); ?></b></p>
                        </div>
                        <div>
                            <a href="manage_request.php?id=<?php echo $row['id']; ?>&action=approve" class="btn btn-success btn-sm">Approve</a>
                            <a href="manage_request.php?id=<?php echo $row['id']; ?>&action=reject" class="btn btn-danger btn-sm">Reject</a>
                        </div>
                    </li>
                <?php endwhile; ?>
            </ul>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4>Request Edit Access for Other Articles</h4>
        </div>
        <div class="card-body">
            <ul class="list-group list-group-flush">
                <?php while ($row = $all_articles_result->fetch_assoc()): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <h5><?php echo htmlspecialchars($row['title']); ?></h5>
                            <small class="text-muted">By <?php echo htmlspecialchars($row['author_name']); ?></small>
                        </div>
                        <a href="request_edit_access.php?id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">Request Edit Access</a>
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
