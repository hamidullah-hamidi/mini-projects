<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
?>

<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Dark Bootstrap Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <!-- CSS Links -->
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css" />
    <link rel="stylesheet" href="vendor/font-awesome/css/font-awesome.min.css" />
    <link rel="stylesheet" href="css/font.css" />
    <link rel="stylesheet" href="css/style.default.css" id="theme-stylesheet" />
    <link rel="stylesheet" href="css/custom.css" />
    <link rel="shortcut icon" href="img/favicon.ico" />
  </head>
  <body>
    <header class="header">
      <nav class="navbar navbar-expand-lg">
        <div class="search-panel">
          <div class="search-inner d-flex align-items-center justify-content-center">
            <div class="close-btn">Close <i class="fa fa-close"></i></div>
            <form id="searchForm" action="#">
              <div class="form-group">
                <input type="search" name="search" placeholder="What are you searching for..." />
                <button type="submit" class="submit">Search</button>
              </div>
            </form>
          </div>
        </div>
        <div class="container-fluid d-flex align-items-center justify-content-between">
          <div class="navbar-header d-flex align-items-center">
            <a href="dashboard.php" class="navbar-brand">
              <div class="brand-text brand-big visible text-uppercase">
                <strong class="text-primary">Dark</strong><strong>Admin</strong>
              </div>
              <div class="brand-text brand-sm">
                <strong class="text-primary">D</strong><strong>A</strong>
              </div>
            </a>
            <button class="sidebar-toggle" onclick="history.back(); return false;">
              <i class="fa fa-long-arrow-left"></i>
            </button>
          </div>

          <!-- 👇 قسمت اطلاعات کاربر -->
          <div class="d-flex align-items-center">
            <div class="me-3 text-end">
              <strong><?= htmlspecialchars($_SESSION['username'] ?? 'Guest') ?></strong>
              <div class="text-muted small"><?= $_SESSION['userType'] ?></div>
            </div>
            <img
              src="./assets//images//2763549.jpg"
              alt="User Avatar"
              style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; margin-left: 10px"
            />
          </div>

          <!-- دکمه خروج -->
          <div class="list-inline-item logout ms-3">
            <a id="logout" href="./index.php" class="nav-link">
              Logout <i class="icon-logout"></i>
            </a>
          </div>
        </div>
      </nav>
    </header>
