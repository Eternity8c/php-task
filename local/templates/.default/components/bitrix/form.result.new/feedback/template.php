<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
?>

<?php
if ($arResult["isFormErrors"] == "Y") {
    echo $arResult["FORM_ERRORS_TEXT"];
}
?>

<? if ($arResult["isFormNote"] != "Y"): ?>
    <div class="content-form">
        <?= $arResult["FORM_HEADER"] ?>
        <? foreach ($arResult["QUESTIONS"] as $sid => $arItem): ?>
            <div class="field">
                <label class="field-title">
                    <?= $arItem["CAPTION"] ?><? if ($arItem["REQUIRED"] == "Y"): ?> <?= $arResult["REQUIRED_SIGN"] ?><? endif ?>
                </label>
                <div class="form-input">
                    <?= $arItem["HTML_CODE"] ?>
                </div>
                <? if (isset($arResult["FORM_ERRORS"][$sid])): ?>
                    <div class="errortext">
                        <?= $arResult["FORM_ERRORS"][$sid] ?>
                    </div>
                <? endif ?>
            </div>
        <? endforeach ?>
        <?= $arResult["SUBMIT_BUTTON"] ?>
        <?= $arResult["FORM_FOOTER"] ?>
    </div>
<? else: ?>
    <?= $arResult["FORM_NOTE"] ?>
<? endif ?>