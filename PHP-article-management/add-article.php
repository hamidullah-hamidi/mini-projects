<?php
session_start();
require_once './includes/db.php';

if (!isset($_SESSION['isLogin'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if ($title && $content && isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $imageName = uniqid() . '_' . $_FILES['image']['name'];
        $imagePath = 'uploads/' . $imageName;

        move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);

        $stmt = $conn->prepare("INSERT INTO articles (title, content, image, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("sss", $title, $content, $imagePath);

        if ($stmt->execute()) {
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Error saving article: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $error = "All fields including image are required!";
    }
}

require_once "./includes/header.php";
?>

<div class="container py-5" style="max-width: 600px;">
    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="card-title mb-4 text-center text-primary">Add New Article</h2>

            <?php if (isset($error)) : ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" novalidate>
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" id="title" name="title" class="form-control" placeholder="Add Title" required>
                </div>

                <div class="mb-3">
                    <label for="content" class="form-label">Content</label>
                    <textarea id="content" name="content" class="form-control" rows="6" placeholder="Add Content" required></textarea>
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label">Article Image</label>
                    <input type="file" id="image" name="image" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="fa fa-plus"> </i> Add Article
                </button>
            </form>

            <a href="dashboard.php" class="btn btn-link mt-3 d-block text-center">Return to Dashboard</a>
        </div>
    </div>
</div>

<!-- Bootstrap JS Bundle -->
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>
