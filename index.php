<?php

require __DIR__ . '/config.php';

$pageTitle = 'خانه';
$featured = array_slice($products, 0, 4);

$categories = [
    ['01', 'گردنبند', 'ظرافتی نزدیک به قلب', 'necklace', 'cat-one', 'گردنبند طلای ظریف'],
    ['02', 'انگشتر', 'درخشش در هر نگاه', 'ring', 'cat-two', 'انگشتر طلای زنانه'],
    ['03', 'گوشواره', 'جزئیاتی که می‌درخشند', 'earring', 'cat-three', 'گوشواره طلای ظریف'],
    ['04', 'دستبند', 'همراه لحظه‌های تو', 'bracelet', 'cat-four', 'دستبند طلای زنانه'],
];

require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <span class="eyebrow"><i></i> مجموعه منتخب زیورآلات ۱۴۰۵</span>

            <h1>
                درخشش تو،
                <br>
                <em>امضای زیبایی توست.</em>
            </h1>

            <p>
                از لحظه‌های ساده تا خاطره‌های فراموش‌نشدنی؛
                طلایی را انتخاب کن که داستان تو را روایت می‌کند.
            </p>

            <div class="hero-actions">
                <a class="btn btn-dark" href="products.php">مشاهده محصولات <span>←</span></a>
                <a class="text-link" href="about.php">داستان زرین <span>↗</span></a>
            </div>

            <div class="hero-proof">
                <div class="proof-avatars">
                    <b>ز</b>
                    <b>✦</b>
                    <b>۱۸</b>
                </div>

                <span>
                    <strong>بیش از ۲,۵۰۰</strong>
                    انتخاب درخشان
                </span>

                <span class="proof-divider"></span>

                <span>
                    <span class="proof-stars">★★★★★</span>
                    <small>رضایت مشتریان</small>
                </span>
            </div>
        </div>

        <div class="hero-visual">
            <div class="hero-image-main">
                <img src="assets/images/hero.jpg" alt="مجموعه لوکس زیورآلات طلای زرین" fetchpriority="high">
            </div>

            <div class="hero-image-small">
                <img src="assets/images/necklace.jpg" alt="گردنبند طلای زرین" loading="lazy">
            </div>

            <div class="floating-note">
                <span>✦</span>
                <div>
                    <b>طلای ۱۸ عیار</b>
                    <small>اصالت، زیبایی، ماندگاری</small>
                </div>
            </div>

            <div class="hero-stamp">
                ZARIN
                <br>
                <small>EST. 2021</small>
            </div>
        </div>
    </div>
</section>

<section class="trust-strip">
    <div class="container trust-grid">
        <div>
            <span>✧</span>
            <b>ضمانت اصالت کالا</b>
            <small>همراه با فاکتور معتبر</small>
        </div>
        <div>
            <span>◇</span>
            <b>ارسال امن و سریع</b>
            <small>بسته‌بندی ویژه و مطمئن</small>
        </div>
        <div>
            <span>♧</span>
            <b>پشتیبانی اختصاصی</b>
            <small>در تمام مراحل خرید</small>
        </div>
        <div>
            <span>✦</span>
            <b>طراحی ماندگار</b>
            <small>انتخابی برای همیشه</small>
        </div>
    </div>
</section>

<section class="section container">
    <div class="section-heading">
        <div>
            <span class="eyebrow">انتخاب بر اساس سلیقه تو</span>
            <h2>دنیای <em>زیبای زرین</em></h2>
        </div>
        <a class="text-link" href="products.php">همه دسته‌بندی‌ها ←</a>
    </div>

    <div class="category-grid">
        <?php foreach ($categories as [$number, $name, $tagline, $image, $class, $alt]): ?>
            <a class="category-card <?= $class ?>" href="products.php?category=<?= urlencode($name) ?>">
                <img src="assets/images/<?= $image ?>.jpg" alt="<?= $alt ?>" loading="lazy">
                <span><?= $number ?></span>
                <b><?= $name ?></b>
                <small><?= $tagline ?></small>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="featured-section">
    <div class="container">
        <div class="section-heading">
            <div>
                <span class="eyebrow">منتخب‌های این هفته</span>
                <h2>محبوب‌ترین <em>انتخاب‌ها</em></h2>
            </div>
            <a class="text-link" href="products.php">مشاهده همه محصولات ←</a>
        </div>

        <div class="product-grid">
            <?php foreach ($featured as $product): ?>
                <?php product_card($product); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="editorial container">
    <div class="editorial-image">
        <img src="assets/images/banner.jpg" alt="جزئیات طراحی زیورآلات طلای زرین" loading="lazy">
        <span>THE ART OF GOLD</span>
    </div>

    <div class="editorial-copy">
        <span class="eyebrow">نگاهی به فلسفه زرین</span>

        <h2>زیبایی، در <em>ماندگاری</em> معنا پیدا می‌کند.</h2>

        <p>
            ما باور داریم طلا فقط یک زیور نیست؛ نشانی از سلیقه،
            خاطره و لحظه‌هایی است که ارزش نگه‌داشتن دارند.
            به همین دلیل در هر انتخاب، کیفیت و ظرافت را در کنار هم قرار داده‌ایم.
        </p>

        <a class="btn btn-outline" href="about.php">بیشتر درباره ما <span>←</span></a>

        <div class="editorial-sign">
            Zarin
            <small>Fine jewelry, forever.</small>
        </div>
    </div>
</section>

<section class="newsletter">
    <div class="container newsletter-inner">
        <div>
            <span class="eyebrow">نامه‌های زرین</span>
            <h2>از تازه‌ترین درخشش‌ها <em>باخبر شو.</em></h2>
            <p>برای اطلاع از مجموعه‌های جدید و پیشنهادهای ویژه عضو شو.</p>
        </div>

        <form class="newsletter-form" data-demo-form>
            <input type="email" name="email" required autocomplete="email" placeholder="آدرس ایمیل شما" aria-label="آدرس ایمیل شما">
            <button type="submit" class="btn btn-dark">عضویت <span>←</span></button>
        </form>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
