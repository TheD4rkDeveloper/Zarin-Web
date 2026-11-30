<?php

require __DIR__ . '/config.php';

$pageTitle = 'درباره ما';
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner">
    <div class="container">
        <div class="breadcrumbs"><a href="index.php">خانه</a> / درباره زرین</div>
        <span class="eyebrow">OUR STORY</span>
        <h1>داستانی از <em>ظرافت و اصالت</em></h1>
        <p>هر درخشش، قصه‌ای دارد؛ قصه زرین از عشق به جزئیات آغاز شد.</p>
    </div>
</section>

<section class="container story-grid">
    <div class="story-image">
        <img src="assets/images/hero.jpg" alt="زیورآلات گالری زرین" loading="lazy">
        <span>CRAFTED WITH CARE</span>
    </div>

    <div class="story-copy">
        <span class="eyebrow">از سال ۱۴۰۰ کنار شما</span>

        <h2>
            طلا برای امروز؛
            <br>
            <em>خاطره برای همیشه.</em>
        </h2>

        <p>
            زرین با یک باور ساده شکل گرفت: خرید طلا باید تجربه‌ای آرام، شفاف و لذت‌بخش باشد.
            ما مجموعه‌ای از زیورآلات منتخب را گرد هم آورده‌ایم تا پیدا کردن قطعه‌ای هماهنگ با سلیقه شما آسان‌تر شود.
        </p>

        <p>
            در انتخاب هر محصول، به طراحی، کیفیت ساخت، ظرافت پرداخت و شفافیت اطلاعات توجه می‌کنیم.
            هدف ما ساختن رابطه‌ای ماندگار با کسانی است که زیبایی را در جزئیات می‌بینند.
        </p>

        <a class="btn btn-dark" href="products.php">دیدن مجموعه زرین ←</a>
    </div>
</section>

<section class="values-section">
    <div class="container">
        <div class="section-heading centered">
            <div>
                <span class="eyebrow">آنچه به آن باور داریم</span>
                <h2>اصول <em>زرین</em></h2>
            </div>
        </div>

        <div class="values-grid">
            <div>
                <span>✧</span>
                <h3>اصالت و شفافیت</h3>
                <p>اطلاعات روشن درباره عیار، وزن و مشخصات هر محصول.</p>
            </div>
            <div>
                <span>◇</span>
                <h3>انتخاب با وسواس</h3>
                <p>توجه به جزئیات و کیفیت در تمام مجموعه‌ها.</p>
            </div>
            <div>
                <span>♡</span>
                <h3>احترام به اعتماد</h3>
                <p>پشتیبانی همراه و تجربه خریدی مطمئن و دلنشین.</p>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
