<?php
session_start();
require_once './includes/db.php';

if (!isset($_SESSION['isLogin'])) {
    header("Location: index.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: articles-list.php");
    exit;
}

$id = (int) $_GET['id'];

// دریافت اطلاعات مقاله از دیتابیس
$stmt = $conn->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$article = $result->fetch_assoc();

if (!$article) {
    header("Location: articles-list.php?msg=not_found");
    exit;
}

$error = null;

$currentImage = $article['image'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    $error = '';
    $currentImage = '';

    if ($title && $content) {

        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir);
        }

        if (!empty($_FILES['image']['name'])) {
            $fileName = $_FILES['image']['name'];
            $tmpName = $_FILES['image']['tmp_name'];
            $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array($fileExt, $allowed)) {
                $newName = uniqid() . '.' . $fileExt;
                $targetPath = $uploadDir . $newName;

                if (move_uploaded_file($tmpName, $targetPath)) {
                    $currentImage = $targetPath;
                } else {
                    $error = "Error to save in DB";
                }
            } else {
                $error = "Just accept JPG, PNG, Svg";
            }
        }

        if (!$error) {
            $stmt = $conn->prepare("UPDATE articles SET title=?, content=?, image=? WHERE id=?");
            $stmt->bind_param("sssi", $title, $content, $currentImage, $id);
            $stmt->execute();
            $stmt->close();

            header("Location: articles-list.php?msg=updated");
            exit;
        }

    } else {
        $error = "Must have title and content";
    }
}


require_once "./includes/header.php";
?>

<div class="container py-5" style="max-width: 600px;">
    <h2 class="text-primary mb-4">Edit Article</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" novalidate>
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input
                type="text"
                id="title"
                name="title"
                class="form-control"
                value="<?= htmlspecialchars($article['title']) ?>"
                required
            >
        </div>

        <div class="mb-3">
            <label for="content" class="form-label">Content</label>
            <textarea
                id="content"
                name="content"
                rows="6"
                class="form-control"
                required
            ><?= htmlspecialchars($article['content']) ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Current Image</label><br>
            <?php if ($currentImage): ?>
                <img src="<?= htmlspecialchars($currentImage) ?>" alt="Current Image" style="max-width: 200px; max-height: 120px; object-fit: cover; border-radius: 6px;">
            <?php else: ?>
                <p>No image uploaded.</p>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Change Image (optional)</label>
            <input type="file" name="image" id="image" class="form-control" accept=".jpg,.jpeg,.png,.gif">
        </div>

        <button type="submit" class="btn btn-primary w-100">Update Article</button>
        <a href="articles-list.php" class="btn btn-link mt-3 d-block text-center">Back to Articles List</a>
    </form>
</div>

<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
