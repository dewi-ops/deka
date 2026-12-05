<?php
$user = current_user();
$role = $user['role'] ?? '';
$page = $_GET['page'] ?? 'dashboard';
$flashMessage = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? 'Dashboard') ?> | CRN HRMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="app-shell">
<aside class="sidebar" id="sidebar">
  <a class="brand" href="index.php"><span class="brand-mark">CRN</span><span><b>CRN HRMS</b><small>People Management</small></span></a>
  <div class="nav-caption">MENU UTAMA</div>
  <nav class="nav flex-column">
    <a class="nav-link <?= active_page('dashboard') ?>" href="index.php?page=dashboard"><span>▦</span> Dashboard</a>
    <?php if (in_array($role, ['admin_hr','manajer'], true)): ?>
    <a class="nav-link <?= active_page('employees') ?>" href="index.php?page=employees"><span>♙</span> Data Karyawan</a>
    <?php endif; ?>
    <?php if ($role === 'admin_hr'): ?>
    <div class="nav-caption mt-4">PENGELOLAAN DATA</div>
    <a class="nav-link <?= active_page('departments') ?>" href="index.php?page=departments"><span>▤</span> Departemen</a>
    <a class="nav-link <?= active_page('positions') ?>" href="index.php?page=positions"><span>▣</span> Jabatan</a>
    <a class="nav-link <?= active_page('statuses') ?>" href="index.php?page=statuses"><span>◷</span> Status Kerja</a>
    <a class="nav-link <?= active_page('users') ?>" href="index.php?page=users"><span>♧</span> Manajemen Pengguna</a>
    <?php endif; ?>
    <?php if (in_array($role, ['admin_hr','manajer'], true)): ?>
    <div class="nav-caption mt-4">ANALISIS</div>
    <a class="nav-link <?= active_page('reports') ?>" href="index.php?page=reports"><span>▥</span> Laporan Karyawan</a>
    <?php endif; ?>
  </nav>
  <div class="sidebar-bottom">
    <div class="user-mini"><div class="avatar"><?= e(strtoupper(substr($user['name'] ?? 'U',0,1))) ?></div><div><b><?= e($user['name'] ?? '') ?></b><small><?= e(role_label($role)) ?></small></div></div>
    <a class="nav-link logout-link" href="logout.php"><span>↪</span> Keluar</a>
  </div>
</aside>
<main class="main-area">
<header class="topbar">
  <button class="btn btn-light d-lg-none" id="menuToggle" type="button">☰</button>
  <div><div class="eyebrow">PT CITA RASA NUSANTARA</div><h1><?= e($pageTitle ?? 'Dashboard') ?></h1></div>
  <div class="top-user"><span class="status-dot"></span><span><?= e($user['name'] ?? '') ?></span><span class="role-chip"><?= e(role_label($role)) ?></span></div>
</header>
<div class="content-wrap">
<?php if ($flashMessage): ?>
<div class="alert alert-<?= e($flashMessage['type']) ?> alert-dismissible fade show" role="alert"><?= e($flashMessage['message']) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
