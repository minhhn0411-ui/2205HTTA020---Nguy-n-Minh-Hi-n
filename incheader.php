<?php require_once "incconfig.php"; ?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>HienApp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">HienApp</a>

    <ul class="navbar-nav ms-auto">
      <?php if(isset($_SESSION["user_id"])): ?>
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="tasksindex.php">Tasks</a></li>
        <li class="nav-item"><a class="nav-link" href="authlogout.php">Đăng xuất (<?= e($_SESSION["username"]) ?>)</a></li>
      <?php else: ?>
        <li class="nav-item"><a class="nav-link" href="authlogin.php">Đăng nhập</a></li>
        <li class="nav-item"><a class="nav-link" href="authregister.php">Đăng ký</a></li>
      <?php endif; ?>
    </ul>
  </div>
</nav>

<div class="container">
