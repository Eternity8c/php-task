<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
?>

<?php
if ($arResult["isFormErrors"] == "Y") {
    echo $arResult["FORM_ERRORS_TEXT"];
}
?>

<? if ($arResult["isFormNote"] != "Y"): ?>
    <div class="form">
        <?= $arResult["FORM_HEADER"] ?>
        <? foreach ($arResult["QUESTIONS"] as $sid => $arItem): ?>
            <label>
                <?= $arItem["CAPTION"] ?><? if ($arItem["REQUIRED"] == "Y"): ?> <?= $arResult["REQUIRED_SIGN"] ?><? endif ?>
                <?= $arItem["HTML_CODE"] ?>
            </label>
            <? if (isset($arResult["FORM_ERRORS"][$sid])): ?>
                <span class="field-error"><?= $arResult["FORM_ERRORS"][$sid] ?></span>
            <? endif ?>
        <? endforeach ?>
        <?= $arResult["SUBMIT_BUTTON"] ?>
        <?= $arResult["FORM_FOOTER"] ?>
    </div>
<? else: ?>
    <?= $arResult["FORM_NOTE"] ?>
<? endif ?>