<?php

declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function money(int|float $amount): string
{
    return number_format($amount);
}

function find_product(array $products, int $id): ?array
{
    foreach ($products as $product) {
        if ($product['id'] === $id) {
            return $product;
        }
    }

    return null;
}

function catalog_json(array $products): string
{
    $catalog = [];

    foreach ($products as $product) {
        $catalog[$product['id']] = [
            'name' => $product['name'],
            'price' => $product['price'],
            'image' => $product['image'],
        ];
    }

    return json_encode($catalog, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);
}

function icon(string $name): string
{
    static $shapes = [
        'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'search' => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
        'user' => '<circle cx="12" cy="8" r="5"/><path d="M20 21a8 8 0 0 0-16 0"/>',
        'bag' => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>',
        'truck' => '<path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/>',
        'badge' => '<path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"/><path d="m9 12 2 2 4-4"/>',
    ];

    return '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true">' . $shapes[$name] . '</svg>';
}

function brand(bool $light = false): string
{
    $class = $light ? 'brand brand-light' : 'brand';

    return '<a class="' . $class . '" href="index.php">'
        . '<span class="brand-mark">ز</span>'
        . '<span class="brand-text"><b>زرین</b><small>GOLD GALLERY</small></span>'
        . '</a>';
}

function product_card(array $product, bool $filterable = false): void
{
    $url = 'product.php?id=' . $product['id'];
    $name = e($product['name']);
    $attributes = $filterable
        ? ' data-product-card data-name="' . e($product['name'] . ' ' . $product['category']) . '" data-price="' . $product['price'] . '"'
        : '';
    ?>
    <article class="product-card"<?= $attributes ?>>
        <a class="product-image" href="<?= $url ?>">
            <img src="<?= e($product['image']) ?>" alt="<?= $name ?>" loading="lazy">
            <?php if ($product['badge'] !== ''): ?>
                <span class="product-badge"><?= e($product['badge']) ?></span>
            <?php endif; ?>
        </a>

        <button type="button" class="favorite-btn" data-favorite="<?= $product['id'] ?>" aria-label="افزودن <?= $name ?> به علاقه‌مندی‌ها">♡</button>

        <div class="product-info">
            <small><?= e($product['category']) ?> · <?= e($product['purity']) ?></small>

            <a href="<?= $url ?>">
                <h3><?= $name ?></h3>
            </a>

            <div class="product-meta">
                <span><?= e($product['weight']) ?></span>
                <b><?= money($product['price']) ?> <small><?= CURRENCY ?></small></b>
            </div>

            <button type="button" class="add-cart" data-add-cart="<?= $product['id'] ?>">
                افزودن به سبد <span>＋</span>
            </button>
        </div>
    </article>
    <?php
}
