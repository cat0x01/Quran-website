<?php

declare(strict_types=1);

require __DIR__ . '/src/quran-api.php';

if (array_key_exists('api', $_GET)) {
    handleQuranRequest($_GET['api']);
}

require __DIR__ . '/index.html';
