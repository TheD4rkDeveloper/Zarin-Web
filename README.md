# زرین گالری

قالب فروشگاه طلا با PHP، HTML، CSS و JavaScript.

## صفحات

- `index.php` صفحه اصلی
- `products.php` فهرست محصولات، جستجو و مرتب‌سازی
- `product.php` جزئیات محصول
- `about.php` درباره ما
- `contact.php` تماس با ما
- `login.php` ورود
- `cart.php` سبد خرید

## اجرا

1. پوشه را داخل `htdocs` در XAMPP (یا ریشه هر وب‌سرور PHP) قرار دهید.
2. Apache را اجرا کنید.
3. آدرس `http://localhost/zarin-gold-shop/` را باز کنید.

نیاز به دیتابیس ندارد. محصولات در `config.php` تعریف شده‌اند و سبد خرید با `localStorage` مرورگر کار می‌کند. فرم‌ها، ورود و پرداخت نمایشی هستند و داده‌ای ارسال نمی‌کنند.

## ساختار

- `config.php` تنظیمات سایت و لیست محصولات
- `includes/` هدر، فوتر و توابع کمکی
- `assets/css/style.css` استایل‌ها
- `assets/js/app.js` سبد خرید، جستجو، مرتب‌سازی و منوی موبایل
- `assets/images/` تصاویر محصولات
