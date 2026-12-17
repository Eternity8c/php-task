<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$arComponentDescription = [
    'NAME'        => 'Элементы инфоблоков по типу',
    'DESCRIPTION' => 'Выводит элементы по типу инфоблока или по его ID, группируя в ITEMS по ID инфоблока',
    'SORT'        => 10,
    'CACHE_PATH'  => 'Y',
    'PATH'        => [
        'ID'   => 'academy',
        'NAME' => 'Academy',
    ],
];
