<?php

use Bitrix\Main\Loader;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

Loader::includeModule('academy.log');

AddEventHandler('iblock', 'OnAfterIBlockElementAdd', 'academyLogOnAdd');
AddEventHandler('iblock', 'OnAfterIBlockElementUpdate', 'academyLogOnUpdate');
