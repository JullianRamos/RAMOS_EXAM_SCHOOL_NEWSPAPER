<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Newspaper</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/school_newspaper/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="/school_newspaper/index.php">
            <i class="bi bi-newspaper me-2"></i>School Newspaper
        </a>
        
        <div class="d-flex align-items-center">
            <?php if (isset($_SESSION['user_id'])): ?>
                <span class="text-white me-3 d-none d-md-inline">
                    Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>
                </span>
                <a href="<?php echo ($_SESSION['role'] == 'admin') ? 'admin/index_admin.php' : 'writer/index_writer.php'; ?>" 
                   class="btn btn-outline-light btn-sm me-2">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="auth/logout.php" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            <?php else: ?>
                <a href="auth/login.php" class="btn btn-outline-light btn-sm me-2">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </a>
                <a href="auth/register.php" class="btn btn-light btn-sm text-primary">
                    <i class="bi bi-person-plus"></i> Register
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>
