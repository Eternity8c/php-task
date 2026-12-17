<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

foreach ($arResult['ITEMS'] as $iblockId => $items) {
    echo '<h2>Инфоблок ' . $iblockId . '</h2>';

    foreach ($items as $item) {
        echo '<p>' . $item['NAME'] . '</p>';
    }
}
