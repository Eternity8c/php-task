<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
?>

<div class="list">
    <? foreach ($arResult['ITEMS'] as $arItem): ?>
        <div class="news-item">
            <span class="news-date"><?= $arItem["DISPLAY_ACTIVE_FROM"] ?></span>
            <a class="news-link" href="<?= $arItem["DETAIL_PAGE_URL"] ?>"> <?= $arItem["NAME"] ?></a>
            <div class="news-text"><?= $arItem["PREVIEW_TEXT"] ?></div>
        </div>
    <? endforeach ?>
</div>