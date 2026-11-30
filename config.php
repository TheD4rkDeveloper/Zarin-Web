<?php

declare(strict_types=1);

const SITE_NAME = 'زرین گالری';
const CURRENCY = 'تومان';

require __DIR__ . '/includes/functions.php';

$products = [
    [
        'id' => 1,
        'name' => 'گردنبند طلای ونوس',
        'category' => 'گردنبند',
        'weight' => '۲٫۴۵ گرم',
        'purity' => '۱۸ عیار',
        'price' => 18450000,
        'old_price' => 19900000,
        'badge' => 'پرفروش',
        'image' => 'assets/images/necklace.jpg',
        'description' => 'گردنبندی ظریف و چشم‌نواز با طراحی مینیمال؛ انتخابی زیبا برای استفاده روزمره و هدیه‌های ماندگار.',
    ],
    [
        'id' => 2,
        'name' => 'گوشواره مینیمال آوا',
        'category' => 'گوشواره',
        'weight' => '۱٫۸۰ گرم',
        'purity' => '۱۸ عیار',
        'price' => 13980000,
        'old_price' => 0,
        'badge' => 'جدید',
        'image' => 'assets/images/earring.jpg',
        'description' => 'طراحی ساده و در عین حال خاص با پرداخت براق و ظرافتی که با هر استایلی هماهنگ می‌شود.',
    ],
    [
        'id' => 3,
        'name' => 'دستبند طلای کارتیه',
        'category' => 'دستبند',
        'weight' => '۳٫۲۰ گرم',
        'purity' => '۱۸ عیار',
        'price' => 24700000,
        'old_price' => 25900000,
        'badge' => 'پیشنهاد ویژه',
        'image' => 'assets/images/bracelet.jpg',
        'description' => 'دستبندی کلاسیک با زنجیر خوش‌فرم و قفل مطمئن؛ مناسب برای ترکیب با زیورآلات دیگر.',
    ],
    [
        'id' => 4,
        'name' => 'انگشتر طلای آترین',
        'category' => 'انگشتر',
        'weight' => '۲٫۱۰ گرم',
        'purity' => '۱۸ عیار',
        'price' => 16800000,
        'old_price' => 0,
        'badge' => '',
        'image' => 'assets/images/ring.jpg',
        'description' => 'انگشتری ظریف با فرم مدرن و جزئیات دقیق؛ درخشش ملایم برای لحظه‌های خاص.',
    ],
    [
        'id' => 5,
        'name' => 'پلاک قلب روژان',
        'category' => 'پلاک',
        'weight' => '۱٫۳۵ گرم',
        'purity' => '۱۸ عیار',
        'price' => 10950000,
        'old_price' => 0,
        'badge' => 'محبوب',
        'image' => 'assets/images/pendant.jpg',
        'description' => 'پلاک قلب با طراحی لطیف و ظریف، هدیه‌ای ماندگار برای عزیزانتان.',
    ],
    [
        'id' => 6,
        'name' => 'النگو طلای کلاسیک',
        'category' => 'النگو',
        'weight' => '۵٫۶۰ گرم',
        'purity' => '۱۸ عیار',
        'price' => 42600000,
        'old_price' => 44900000,
        'badge' => '',
        'image' => 'assets/images/bracelet.jpg',
        'description' => 'النگویی خوش‌ساخت با جلوه‌ای اصیل؛ مناسب دوست‌داران طراحی‌های همیشه‌مد روز.',
    ],
];
