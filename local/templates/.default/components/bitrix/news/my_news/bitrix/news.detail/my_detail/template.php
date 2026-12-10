<?php

use Bitrix\Main\Text\HtmlFilter;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
	die();
}

/**
 * @var array $arResult
 */

?>

<article class="news-card">
	<p class="news-card__date"><?= $arResult['DISPLAY_ACTIVE_FROM'] ?></p>
	<?= $arResult['DETAIL_TEXT'] ?>
	<?php if (!empty($arResult['DETAIL_PICTURE']['SRC'])): ?>
		<img src="<?= $arResult['DETAIL_PICTURE']['SRC'] ?>">
	<?php endif; ?>
</article>