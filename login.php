<?php

require __DIR__ . '/config.php';

$pageTitle = 'ورود به حساب';
require __DIR__ . '/includes/header.php';
?>
<section class="auth-wrap">
    <div class="auth-art">
        <img src="assets/images/pendant.jpg" alt="زیورآلات زرین">
        <div>
            <span>YOUR MOMENTS,</span>
            <b>YOUR GOLD.</b>
        </div>
    </div>

    <form class="auth-form" data-demo-form>
        <span class="eyebrow">ZARIN ACCOUNT</span>
        <h1>به زرین <em>خوش آمدی.</em></h1>
        <p>برای تجربه‌ای شخصی‌تر وارد حساب کاربری خود شو.</p>

        <label>
            شماره موبایل
            <input type="tel" name="phone" required autocomplete="tel" inputmode="tel" placeholder="مثلاً ۰۹۱۲۱۲۳۴۵۶۷">
        </label>

        <button type="submit" class="btn btn-dark btn-wide">دریافت کد ورود <span>←</span></button>

        <small class="form-note">ورود و ثبت‌نام در این نسخه صرفاً نمایشی است.</small>

        <a class="text-link" href="products.php">بازگشت به فروشگاه</a>
    </form>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
