<?php
session_start();
require_once './includes/db.php';

// خروج از حساب
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

// ورود کاربر
if (isset($_POST['submit_data'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        // بررسی وجود کاربر در دیتابیس
        // چرا از علاکت ؟ استفاده کردیم؟
        // برای جلوگیری از SQL Injection — یعنی جلوگیری از هک کردن پایگاه‌داده.
        $stmt = $conn->prepare("SELECT id, username, password, user_type FROM users WHERE username = ?");
      
         // در این جا جایگزین میکنیم
        $stmt->bind_param("s", $username);
        // SELECT id, username, password, user_type FROM users WHERE username = 'hamid'
        $stmt->execute();
        $result = $stmt->get_result();

        // fetch_assoc() یعنی داده‌ها را با کلیدهای ستون‌ها برمی‌گرداند،
        if ($user = $result->fetch_assoc()) {
            if (password_verify($password, $user['password'])) {
                // ورود موفق
                $_SESSION['isLogin'] = true;
                $_SESSION['username'] = $user['username'];
                $_SESSION['userType'] = $user['user_type'];
                $_SESSION['userId'] = $user['id'];

                header("Location: dashboard.php");
                exit;
            }
        }
        // نام کاربری یا رمز اشتباه
        header("Location: index.php?msg=error");
        exit;
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Login</title>
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/libs/css/style.css">
</head>
<body style="display:flex; align-items:center; height:100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-sm">
                    <div class="card-header text-center">
                        <h2>Article Management System</h2>
                        <p>Please enter your user information.</p>
                    </div>
                    <div class="card-body">
                        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'error'): ?>
                            <div class="alert alert-danger">Incorrect username or password.</div>
                        <?php endif; ?>
                        <form method="post">
                            <div class="form-group">
                                <input type="text" class="form-control" name="username" placeholder="Username" required>
                            </div>
                            <div class="form-group">
                                <input type="password" class="form-control" name="password" placeholder="Password" required>
                            </div>
                            <div class="form-group form-check">
                                <input type="checkbox" class="form-check-input" name="remember_me">
                                <label class="form-check-label">Remember Me</label>
                            </div>
                            <button type="submit" name="submit_data" class="btn btn-primary btn-block">Sign in</button>
                        </form>
                    </div>
                    <div class="card-footer text-center">
                        <a href="signup.php">Create an account</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="assets/vendor/jquery/jquery-3.3.1.min.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>
</body>
</html>
