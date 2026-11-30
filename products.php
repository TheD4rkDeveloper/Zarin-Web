<?php

require __DIR__ . '/config.php';

$categories = ['همه', 'گردنبند', 'گوشواره', 'دستبند', 'انگشتر', 'پلاک', 'النگو'];
$category = $_GET['category'] ?? 'همه';

if (!in_array($category, $categories, true)) {
    $category = 'همه';
}

$visible = $category === 'همه'
    ? $products
    : array_filter($products, static fn (array $product): bool => $product['category'] === $category);

$pageTitle = 'فروشگاه';
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner">
    <div class="container">
        <div class="breadcrumbs"><a href="index.php">خانه</a> / فروشگاه</div>
        <span class="eyebrow">COLLECTION 2026</span>
        <h1>زیورآلات <em>زرین</em></h1>
        <p>قطعه‌ای را پیدا کن که با داستان تو هماهنگ است.</p>
    </div>
</section>

<section class="container shop-layout">
    <aside class="shop-sidebar">
        <div class="filter-title">
            <h3>فیلتر محصولات</h3>
            <a href="products.php">حذف فیلتر</a>
        </div>

        <div class="filter-group">
            <b>دسته‌بندی</b>
            <?php foreach ($categories as $item): ?>
                <a
                    class="<?= $item === $category ? 'selected' : '' ?>"
                    href="products.php<?= $item === 'همه' ? '' : '?category=' . urlencode($item) ?>"
                ><?= $item ?><span>›</span></a>
            <?php endforeach; ?>
        </div>

        <div class="filter-group">
            <b>عیار طلا</b>
            <label class="check-row"><input type="checkbox" checked disabled> طلای ۱۸ عیار</label>
        </div>

        <div class="filter-group">
            <b>راهنمای خرید</b>
            <p class="muted small">تمام محصولات با مشخصات وزن و عیار و فاکتور معتبر ارائه می‌شوند.</p>
        </div>
    </aside>

    <div class="shop-content">
        <div class="shop-toolbar">
            <div>
                <b>نتایج محصولات</b>
                <span><?= count($visible) ?> محصول</span>
            </div>

            <div class="shop-tools">
                <input type="search" placeholder="جستجوی محصول..." aria-label="جستجوی محصول" data-product-search>
                <select aria-label="مرتب‌سازی" data-sort>
                    <option value="default">مرتب‌سازی: پیش‌فرض</option>
                    <option value="low">ارزان‌ترین</option>
                    <option value="high">گران‌ترین</option>
                </select>
            </div>
        </div>

        <div class="product-grid shop-products" data-product-grid>
            <?php foreach ($visible as $product): ?>
                <?php product_card($product, true); ?>
            <?php endforeach; ?>
        </div>

        <div class="empty-state" data-empty hidden>محصولی با این مشخصات پیدا نشد.</div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
