<?php
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php');
$APPLICATION->SetTitle('Новости');

$APPLICATION->IncludeComponent(
	'bitrix:news',
	'my_news',
	[
		'IBLOCK_TYPE' => 'news',
		'IBLOCK_ID' => '1',
		'NEWS_COUNT' => '5',
		'SEF_MODE' => 'Y',
		'SEF_FOLDER' => '/news/',
		'SEF_URL_TEMPLATES' => [
			'news' => '',
			'section' => 'section/#SECTION_CODE#/',
			'detail' => '#ELEMENT_ID#/',
		],
		'SORT_BY1' => 'ACTIVE_FROM',
		'SORT_ORDER1' => 'DESC',
		'DISPLAY_DATE' => 'Y',
		'DISPLAY_NAME' => 'Y',
		'DISPLAY_PICTURE' => 'Y',
		'DISPLAY_PREVIEW_TEXT' => 'Y',
		'SET_TITLE' => 'Y',
		'INCLUDE_IBLOCK_INTO_CHAIN' => 'Y',
		'ADD_SECTIONS_CHAIN' => 'Y',
		'ADD_ELEMENT_CHAIN' => 'Y',
		'SET_STATUS_404' => 'Y',
		'CACHE_TYPE' => 'N',
		'CACHE_TIME' => '3600',
	],
	false
);

require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php');
