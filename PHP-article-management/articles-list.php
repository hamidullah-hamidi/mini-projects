<?php
session_start();
require_once './includes/db.php';

if (!isset($_SESSION['isLogin'])) {
    header("Location: index.php");
    exit;
}


// دریافت مقاله‌ها
$articles = [];
$result = $conn->query("SELECT * FROM articles ORDER BY created_at DESC");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {  /* براساس آرایه فچ کنه  */
        $articles[] = $row;
    }
}


require_once "./includes/header.php";
?>

<style>
    .article-content {
        white-space: pre-wrap;
        word-break: break-word;
        overflow-wrap: break-word;
        max-width: 100%;
        display: block;
    }

    .article-image {
        width: 100px;
        height: 70px;
        object-fit: cover;
        border-radius: 4px;
        margin-right: 15px;
    }

    .article-card {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
    }
</style>

<div class="container py-5" style="max-width: 800px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary">Articles List</h2>
        <?php if ($_SESSION['userType'] === 'admin'): ?>
            <a href="add-article.php" class="btn btn-success">
                <i class="fa fa-plus"></i> Add New Article
            </a>
        <?php endif; ?>
    </div>

    <?php if (count($articles) === 0): ?>
        <div class="alert alert-info text-center">No articles found.</div>
    <?php else: ?>
        <div class="list-group">
            <?php foreach ($articles as $article): ?>
                <div class="list-group-item rounded shadow-sm mb-3 bg-white article-card">
                    <?php if (!empty($article['image'])): ?>
                        <img src="<?= htmlspecialchars($article['image']) ?>" alt="Article Image" class="article-image">
                    <?php endif; ?>

                    <div style="flex: 1; min-width: 0;">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-1"><?= htmlspecialchars($article['title']) ?></h5>
                            <small class="text-muted">Created at: <?= htmlspecialchars($article['created_at']) ?></small>
                        </div>

                        <p class="my-2 article-content"><?= htmlspecialchars($article['content']) ?></p>

                        <?php if ($_SESSION['userType'] === 'admin'): ?>
                            <div class="text-end">
                                <a href="?delete=<?= $article['id'] ?>" class="btn btn-outline-danger btn-sm"
                                   onclick="return confirm('Are you sure you want to delete this article?');">
                                    <i class="fa fa-trash"></i> Delete
                                </a>
                                <a href="edit-article.php?id=<?= $article['id'] ?>" class="btn btn-outline-primary btn-sm ms-2">
                                    <i class="fa fa-edit"></i> Edit
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
