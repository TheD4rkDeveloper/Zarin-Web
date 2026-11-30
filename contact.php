<?php

require __DIR__ . '/config.php';

$pageTitle = 'تماس با ما';
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner">
    <div class="container">
        <div class="breadcrumbs"><a href="index.php">خانه</a> / تماس با ما</div>
        <span class="eyebrow">WE ARE HERE FOR YOU</span>
        <h1>با ما <em>در ارتباط باش.</em></h1>
        <p>برای راهنمایی خرید، پیگیری سفارش یا هر پرسشی، کنار شما هستیم.</p>
    </div>
</section>

<section class="container contact-layout">
    <div class="contact-card">
        <span class="eyebrow">راه‌های ارتباطی</span>
        <h2>منتظر <em>صدای شما</em> هستیم.</h2>

        <div class="contact-item">
            <span>☎</span>
            <div>
                <small>تلفن پشتیبانی</small>
                <b dir="ltr">۰۲۱-۸۸۷۷۶۶۵۵</b>
            </div>
        </div>

        <div class="contact-item">
            <span>⌖</span>
            <div>
                <small>نشانی گالری</small>
                <b>تهران، خیابان ولیعصر، مرکز خرید زرین</b>
            </div>
        </div>

        <div class="contact-item">
            <span>◷</span>
            <div>
                <small>ساعات پاسخگویی</small>
                <b>شنبه تا پنجشنبه، ۱۰ الی ۲۰</b>
            </div>
        </div>

        <div class="contact-item">
            <span>✉</span>
            <div>
                <small>ایمیل</small>
                <b>hello@zaringallery.ir</b>
            </div>
        </div>

        <div class="map-placeholder">
            <span>⌖</span>
            <b>گالری زرین</b>
            <small>تهران · خیابان ولیعصر</small>
        </div>
    </div>

    <form class="contact-form" data-demo-form>
        <span class="eyebrow">فرم پیام</span>
        <h2>چطور می‌توانیم <em>کمکتان کنیم؟</em></h2>

        <label>
            نام و نام خانوادگی
            <input type="text" name="name" required autocomplete="name" placeholder="نام شما">
        </label>

        <label>
            شماره تماس
            <input type="tel" name="phone" required autocomplete="tel" inputmode="tel" placeholder="۰۹۱۲۱۲۳۴۵۶۷">
        </label>

        <label>
            موضوع پیام
            <select name="subject">
                <option>راهنمایی خرید</option>
                <option>پیگیری سفارش</option>
                <option>همکاری</option>
                <option>سایر موارد</option>
            </select>
        </label>

        <label>
            پیام شما
            <textarea name="message" rows="5" required placeholder="پیام خود را بنویسید..."></textarea>
        </label>

        <button type="submit" class="btn btn-dark btn-wide">ارسال پیام <span>←</span></button>

        <small class="form-note">این فرم در نسخه نمایشی است و اطلاعاتی ارسال نمی‌شود.</small>
    </form>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
