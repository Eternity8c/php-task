<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");

$APPLICATION->IncludeComponent(
    "bitrix:form.result.new",
    "feedback",
    array(
        "WEB_FORM_ID" => "1",
        "CACHE_TYPE" => "N",
        "AJAX_MODE" => "N",
        "USE_EXTENDED_ERRORS" => "Y",
    ),
);


require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php");
