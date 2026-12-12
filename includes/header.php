<?php
$pageTitle = $pageTitle ?? 'StockFlow';
$current = basename($_SERVER['PHP_SELF']);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | StockFlow</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="app-shell">
  <aside class="sidebar">
    <a class="brand" href="index.php"><span class="brand-mark">S</span><span>StockFlow<small>INVENTORY CONTROL</small></span></a>
    <div class="nav-label">WORKSPACE</div>
    <nav>
      <a class="<?= $current === 'index.php' ? 'active' : '' ?>" href="index.php"><span>▦</span> Dashboard</a>
      <a class="<?= in_array($current, ['products.php','product_form.php'], true) ? 'active' : '' ?>" href="products.php"><span>▤</span> Products</a>
      <a class="<?= $current === 'movements.php' ? 'active' : '' ?>" href="movements.php"><span>↕</span> Stock movements</a>
    </nav>
    <div class="sidebar-bottom">
      <div class="user-chip"><div class="avatar"><?= strtoupper(substr($_SESSION['name'] ?? 'A',0,1)) ?></div><div><strong><?= e($_SESSION['name'] ?? 'Admin') ?></strong><small>Administrator</small></div></div>
      <a class="logout" href="logout.php">↪ Sign out</a>
    </div>
  </aside>
  <main class="main-content">
    <header class="topbar"><div><span class="eyebrow">INVENTORY WORKSPACE</span><h1><?= e($pageTitle) ?></h1></div><div class="topbar-date"><?= date('D, d M Y') ?></div></header>
    <?php if (!empty($_SESSION['flash'])): ?><div class="flash"><?= e($_SESSION['flash']); unset($_SESSION['flash']); ?></div><?php endif; ?>