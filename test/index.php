<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");

$APPLICATION->IncludeComponent(
    "bitrix:news.list",
    "my_list",
    array(
        "IBLOCK_TYPE" => "news",
        "IBLOCK_ID" => "1",
        "NEWS_COUNT" => "5",
        "SORT_BY1" => "ACTIVE_FROM",
        "SORT_ORDER1" => "DESC",
        "FIELD_CODE" => array("NAME", "PREVIEW_TEXT", "ACTIVE_FROM"),
        "PROPERTY_CODE" => array(""),
        "DETAIL_URL" => "/news/#ELEMENT_ID#/",
        "ACTIVE_DATE_FORMAT" => "d.m.Y",
        "DISPLAY_BOTTOM_PAGER" => "Y",
        "PAGER_TEMPLATE" => ".default",
        "CACHE_TYPE" => "N",
        "CACHE_TIME" => "0",
    ),
    false
);

?>

<?php require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>