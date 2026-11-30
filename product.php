<?php

require __DIR__ . '/config.php';

$product = find_product($products, (int) ($_GET['id'] ?? 0));

if ($product === null) {
    http_response_code(404);
    $pageTitle = 'محصول پیدا نشد';
    require __DIR__ . '/includes/header.php';
    ?>
    <section class="container empty-page">
        <h1>محصول پیدا نشد</h1>
        <a class="btn btn-dark" href="products.php">بازگشت به فروشگاه</a>
    </section>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = $product['name'];
require __DIR__ . '/includes/header.php';
?>
<div class="container product-detail">
    <div class="breadcrumbs">
        <a href="index.php">خانه</a> / <a href="products.php">فروشگاه</a> / <?= e($product['name']) ?>
    </div>

    <div class="detail-grid">
        <div class="detail-photo">
            <img src="<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>" fetchpriority="high">
            <span>۱۸K GOLD</span>
        </div>

        <div class="detail-info">
            <span class="eyebrow"><?= e($product['category']) ?> · مجموعه زرین</span>
            <h1><?= e($product['name']) ?></h1>

            <div class="rating">★★★★★ <small>۴٫۹ از ۵ · نظر خریداران</small></div>

            <p><?= e($product['description']) ?></p>

            <div class="detail-price">
                <small>قیمت نمایشی محصول</small>
                <strong><?= money($product['price']) ?> <small><?= CURRENCY ?></small></strong>
                <?php if ($product['old_price'] > 0): ?>
                    <del><?= money($product['old_price']) ?> <?= CURRENCY ?></del>
                <?php endif; ?>
            </div>

            <div class="spec-list">
                <div><span>وزن تقریبی</span><b><?= e($product['weight']) ?></b></div>
                <div><span>عیار</span><b><?= e($product['purity']) ?></b></div>
                <div><span>وضعیت</span><b class="green">موجود در گالری</b></div>
                <div><span>کد محصول</span><b>ZR-00<?= $product['id'] ?></b></div>
            </div>

            <button type="button" class="btn btn-dark btn-wide" data-add-cart="<?= $product['id'] ?>">
                افزودن به سبد خرید <span>＋</span>
            </button>

            <div class="detail-assurance">
                <span>✧ ضمانت اصالت و عیار</span>
                <span>◇ ارسال امن</span>
                <span>↺ پشتیبانی خرید</span>
            </div>
        </div>
    </div>

    <div class="detail-description">
        <h2>درباره این <em>انتخاب</em></h2>
        <p><?= e($product['description']) ?> هر قطعه با بسته‌بندی اختصاصی زرین و فاکتور مشخصات محصول تقدیم شما می‌شود.</p>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
