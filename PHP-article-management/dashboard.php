<?php
session_start();
if (!isset($_SESSION['isLogin'])) {
    header("Location: index.php");
    exit;
}

require_once "./includes/header.php";
?>

<div class="container py-5">
    <div class="card mx-auto" style="max-width: 500px;">
        <div class="card-body text-center">
            <h2 class="mb-4 text-primary">Welcome <span class="text-info"><?= htmlspecialchars($_SESSION['username']) ?></span></h2>
            <ul class="list-group">

                <?php if ($_SESSION['userType'] === 'admin'): ?>
                    <li class="list-group-item">
                        <a href="add-article.php" class="btn btn-outline-primary w-100">
                            <i class="fa fa-plus"></i> Add Article
                        </a>
                    </li>
                <?php endif; ?>

                <li class="list-group-item">
                    <a href="articles-list.php" class="btn btn-outline-primary w-100">
                        <i class="fa fa-book"></i> View Articles
                    </a>
                </li>

                <?php if ($_SESSION['userType'] === 'admin'): ?>
                    <li class="list-group-item">
                        <a href="manage-users.php" class="btn btn-outline-info w-100">
                            <i class="fa fa-users-cog"></i> Manage Users
                        </a>
                    </li>
                <?php endif; ?>

                <li class="list-group-item">
                    <a href="logout.php" class="btn btn-outline-danger w-100">
                        <i class="fa fa-sign-out"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>

<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
