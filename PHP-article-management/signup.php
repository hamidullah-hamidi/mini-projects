<?php
session_start();
include 'includes/db.php';


$error_messages = [];

function validate_data(array $data): array {
    $errors = [];
    $username = trim($data['username'] ?? '');
    $email = trim($data['email'] ?? '');
    $userType = $data['user-type'] ?? '';
    $password = $data['password'] ?? '';
    $confirmPassword = $data['confirmPassword'] ?? '';

    if (!$username || !$email || !$password || !$confirmPassword || !$userType) {
        $errors[] = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    } elseif (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters.";
    } elseif ($password !== $confirmPassword) {
        $errors[] = "Passwords do not match.";
    } elseif (!in_array($userType, ['admin', 'user'])) {
        $errors[] = "Invalid user type selected.";
    }

    return $errors;
}

if (isset($_POST['register_btn'])) {
    $error_messages = validate_data($_POST);

    if (empty($error_messages)) {
        $username = trim($_POST['username']);
        $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
        $userType = $_POST['user-type'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        // Check if username or email already exists همچنان باعث میشه که کد امن تر بشه و جلو حملات را بگیره
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->bind_param("ss", $email, $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error_messages[] = "Username or email already exists.";
        } else {
            $stmt->close();

            // Insert new user
            $stmt = $conn->prepare("INSERT INTO users (username, email, user_type, password) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $username, $email, $userType, $password);

            if ($stmt->execute()) {
            // مقدار دهی به session بعد از ثبت موفق
            $_SESSION['isLogin'] = true;
            $_SESSION['username'] = $username;
            $_SESSION['email'] = $email;
            $_SESSION['userType'] = $userType;

            header("Location: dashboard.php?msg=success");
            exit;
            } else {
                $error_messages[] = "Error occurred while registering. Please try again.";
            }
        }
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Register</title>
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
    <link href="assets/vendor/fonts/circular-std/style.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/libs/css/style.css">
    <link rel="stylesheet" href="assets/vendor/fonts/fontawesome/css/fontawesome-all.css">
</head>

<body class="d-flex align-items-center" style="min-height: 100vh; padding: 40px 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-sm">
                    <div class="card-header text-center bg-white">
                        <h3 class="mb-1">Registration Form</h3>
                        <p class="text-muted">Please enter your user details.</p>
                        <?php if (($_GET['msg'] ?? '') === 'success'): ?>
                            <div class="alert alert-success">You have registered successfully.</div>
                        <?php elseif (($_GET['msg'] ?? '') === 'error'): ?>
                            <div class="alert alert-danger">An error occurred. Please try again.</div>
                        <?php endif; ?>

                        <?php if (!empty($error_messages)): ?>
                            <ul class="alert alert-warning mb-0">
                                <?php foreach ($error_messages as $message): ?>
                                    <li><?= htmlspecialchars($message) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <form method="post" novalidate>
                            <div class="form-group mb-3">
                                <input type="text" class="form-control form-control-lg" name="username" required placeholder="Username" autocomplete="off" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                            </div>
                            <div class="form-group mb-3">
                                <input type="email" class="form-control form-control-lg" name="email" required placeholder="E-mail" autocomplete="off" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                            </div>
                            <div class="form-group mb-3">
                                <select class="form-select form-control-lg" name="user-type" required>
                                    <option value="" disabled <?= empty($_POST['user-type']) ? 'selected' : '' ?>>Select user type</option>
                                    <option value="admin" <?= (($_POST['user-type'] ?? '') === 'admin') ? 'selected' : '' ?>>Admin</option>
                                    <option value="user" <?= (($_POST['user-type'] ?? '') === 'user') ? 'selected' : '' ?>>User</option>
                                </select>
                            </div>
                            <div class="form-group mb-3">
                                <input type="password" class="form-control form-control-lg" name="password" required placeholder="Password">
                            </div>
                            <div class="form-group mb-4">
                                <input type="password" class="form-control form-control-lg" name="confirmPassword" required placeholder="Confirm Password">
                            </div>
                            <button type="submit" name="register_btn" class="btn btn-primary btn-lg w-100">Register</button>
                        </form>
                    </div>
                    <div class="card-footer text-center bg-white">
                        <p class="mb-0">Already a member? <a href="index.php" class="text-primary">Login here.</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/vendor/jquery/jquery-3.3.1.min.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>
