<?php
$pageTitle = $title ?? APP_NAME;
$userName = $_SESSION['user_name'] ?? 'Guest';
$userRole = $_SESSION['user_role'] ?? 'guest';
$baseUrl = BASE_URL . 'index.php?url=';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - <?= htmlspecialchars(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
    <header class="topbar">
        <div class="topbar__brand">
            <a href="<?= $baseUrl ?>cart"><?= htmlspecialchars(APP_NAME) ?></a>
            <span class="topbar__badge">Store Admin</span>
        </div>

        <nav class="topbar__nav">
            <a href="<?= $baseUrl ?>cart">Keranjang</a>
            <a href="<?= $baseUrl ?>cart/checkout">Checkout</a>
            <?php if ($userRole === 'admin'): ?>
                <span class="topbar__user">Admin: <?= htmlspecialchars($userName) ?></span>
            <?php else: ?>
                <span class="topbar__user"><?= htmlspecialchars($userName) ?></span>
            <?php endif; ?>
        </nav>
    </header>

    <div class="app-shell <?= $userRole === 'admin' ? 'app-shell--with-sidebar' : 'app-shell--full' ?>">
        <?php if ($userRole === 'admin'): ?>
            <?php require BASE_PATH . '/app/views/layouts/sidebar.php'; ?>
        <?php endif; ?>

        <main class="main-content">
            <section class="page-header">
                <div>
                    <p class="eyebrow">Dashboard Toko</p>
                    <h1><?= htmlspecialchars($pageTitle) ?></h1>
                </div>
            </section>

            <?php if (!empty($success)): ?>
                <div class="alert alert--success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="alert alert--danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
