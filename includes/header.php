<?php

$pageTitle ??= SITE_NAME;
$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');

$navItems = [
    ['index.php', 'خانه'],
    ['products.php', 'فروشگاه'],
    ['products.php?category=' . urlencode('گردنبند'), 'گردنبند'],
    ['products.php?category=' . urlencode('انگشتر'), 'انگشتر'],
    ['about.php', 'درباره ما'],
    ['contact.php', 'تماس با ما'],
];
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fffaf3">
    <meta name="description" content="زرین گالری؛ مجموعه‌ای از زیورآلات طلای ۱۸ عیار با طراحی ظریف و ماندگار.">
    <title><?= e($pageTitle) ?> | <?= e(SITE_NAME) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&display=swap">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="announcement">
    <?= icon('truck') ?>
    <span>ارسال رایگان برای سفارش‌های بالای ۳۰ میلیون تومان</span>
    <span class="announcement-separator">✦</span>
    <?= icon('badge') ?>
    <span>تضمین اصالت و عیار طلا</span>
</div>

<header class="site-header">
    <div class="container nav-wrap">
        <button type="button" class="icon-btn mobile-menu-btn" aria-label="باز کردن منو" data-menu-toggle>
            <?= icon('menu') ?>
        </button>

        <?= brand() ?>

        <nav class="main-nav" data-nav>
            <?php foreach ($navItems as [$href, $label]): ?>
                <a href="<?= $href ?>"<?= $href === $currentPage ? ' class="active"' : '' ?>><?= $label ?></a>
            <?php endforeach; ?>
        </nav>

        <div class="nav-actions">
            <a class="icon-btn" href="products.php" aria-label="جستجوی محصولات" title="جستجو">
                <?= icon('search') ?>
            </a>

            <a class="icon-btn" href="login.php" aria-label="حساب کاربری" title="حساب کاربری">
                <?= icon('user') ?>
            </a>

            <a class="cart-link" href="cart.php" aria-label="سبد خرید">
                <span class="cart-link-text">سبد خرید</span>
                <span class="cart-icon"><?= icon('bag') ?></span>
                <i class="cart-count" data-cart-count>0</i>
            </a>
        </div>
    </div>
</header>

<main>
