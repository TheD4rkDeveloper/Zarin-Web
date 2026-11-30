<?php

require __DIR__ . '/config.php';

$pageTitle = 'سبد خرید';
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner">
    <div class="container">
        <div class="breadcrumbs"><a href="index.php">خانه</a> / سبد خرید</div>
        <span class="eyebrow">YOUR SELECTION</span>
        <h1>سبد <em>خرید</em></h1>
        <p>انتخاب‌های درخشان تو، یک‌جا جمع شده‌اند.</p>
    </div>
</section>

<section class="container cart-page">
    <div class="cart-items" data-cart-items></div>

    <aside class="cart-summary">
        <h3>خلاصه سفارش</h3>

        <div>
            <span>تعداد محصولات</span>
            <b data-cart-total-count>۰</b>
        </div>

        <div>
            <span>جمع کل</span>
            <b data-cart-total>۰ <?= CURRENCY ?></b>
        </div>

        <div>
            <span>هزینه ارسال</span>
            <b class="green">رایگان</b>
        </div>

        <hr>

        <p>قیمت‌ها در این نسخه نمایشی هستند و به درگاه پرداخت متصل نیستند.</p>

        <button type="button" class="btn btn-dark btn-wide" data-checkout>ادامه فرایند خرید</button>
    </aside>
</section>

<script type="application/json" data-catalog><?= catalog_json($products) ?></script>

<?php require __DIR__ . '/includes/footer.php'; ?>
