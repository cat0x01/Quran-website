<?php

declare(strict_types=1);

require __DIR__ . '/src/quran-api.php';

if (array_key_exists('api', $_GET)) {
    handleQuranRequest($_GET['api']);
}

?><!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>نور القرآن</title>
    <link rel="stylesheet" href="assets/quran.css">
    <script src="assets/quran.js" defer></script>
</head>
<body>
    <main class="wrap">
        <header class="hero">
            <div class="mark" aria-hidden="true">☪</div>
            <h1>نور القرآن</h1>
            <p class="subtitle">تلاوة، تدبر، وطمأنينة في كل آية</p>
        </header>

        <section class="toolbar" aria-label="خيارات العرض">
            <button type="button" class="theme" id="themeBtn">☾ الوضع الليلي</button>
            <input id="search" class="search" type="search" aria-label="البحث عن سورة"
                   placeholder="ابحث عن سورة..." autocomplete="off">
        </section>

        <section id="grid" class="grid" aria-label="السور">
            <div class="loading" role="status">جارٍ تحميل السور…</div>
        </section>

        <p class="notice">المصدر: Al Quran Cloud · موقع خفيف ومفتوح للجميع</p>
    </main>

    <div id="modal" class="modal">
        <div class="dialog" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
            <div class="dialog-head">
                <h2 id="modalTitle"></h2>
                <button type="button" class="close" id="close" aria-label="إغلاق">×</button>
            </div>
            <div id="ayahs"></div>
        </div>
    </div>
</body>
</html>
