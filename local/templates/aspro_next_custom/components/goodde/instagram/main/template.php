<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<?
if ($arParams["ELEMENTS_PER_LINE"] < 1 && $arParams["ELEMENTS_PER_LINE"] > 5) {
	$arParams["ELEMENTS_PER_LINE"] = 4;
}
if (!empty($arResult['PHOTOS'])) {
	if ($arParams['TITLE']) { ?>
		<h4 class="title-block">Инстаграм <a target="_blank" href="<?= $arParams["TITLE_LINK"] ?>"><?= $arParams['TITLE'] ?></a></h4>
	<? } ?>
	<div class="instagram__holder <?= ($arParams['VIEW_STYLE'] ? 'instagram__holder--' . $arParams['VIEW_STYLE'] : '') ?>">
		<div class="instagram__wrapper">
			<?foreach ($arResult['PHOTOS'] as $key => $arPhoto) {
				$this->AddEditAction($arPhoto['ID'], $arPhoto['EDIT_LINK'], CIBlock::GetArrayByID($arPhoto["IBLOCK_ID"], "ELEMENT_EDIT"));
				$elementsPerLine = $arParams["ELEMENTS_PER_LINE"];
				if ($arParams["FIRST_IS_BIG"] == 'Y' && $elementsPerLine == 6) {
					$elementsPerLine = 5;
				}
				$isSpecial = false;
				if ($arParams["FIRST_IS_BIG"] == 'Y') {
					$isSpecial = true;
				} ?>
				<div class="instagram__item instagram__item-<?= $elementsPerLine ?> <?= ($isSpecial ? 'instagram__item-' . $elementsPerLine . '--special' : '') ?> instagram__item_key-<?=$key?>" id="<?= $this->GetEditAreaId($arPhoto['ID']); ?>">
					<? if ($arParams['SHOW_LINKS'] == 'Y') { ?>
						<a target="_blank" href="<?= $arPhoto['PROPERTY_LINK_VALUE'] ?>" class="instagram__item-link <?= ($arParams['VIEW_STYLE'] == 'boxes' ? 'instagram__item-link--shadow' : '') ?>">
					<? } else { ?>
						<div class="instagram__item-container">
					<? } ?>
					<img class="instagram__item-img" loading="lazy" src="<?= ($arPhoto['DETAIL_PICTURE']['SRC'] ? $arPhoto['DETAIL_PICTURE']['SRC'] : $arPhoto['PROPERTY_IMG_LINK_VALUE']) ?>">
					
					<? if ($arParams['SHOW_COUNT_LIKES'] == 'Y' || $arParams['SHOW_COUNT_COMMENTS'] == 'Y') { ?>
						<div class="instagram__item-info <?= ($arParams['ICONS_POSITION'] ? ' instagram__item-info--' . $arParams['ICONS_POSITION'] : '') ?>">
							<? if ($arParams['SHOW_COUNT_LIKES'] == 'Y') { ?>
								<div class="instagram__item-info-block <?= ($arParams['ICONS_COLOR'] ? ' instagram__item-info-block--' . $arParams['ICONS_COLOR'] : '') ?>">
									<svg viewBox="0 -28 512.001 512" xmlns="http://www.w3.org/2000/svg">
										<path d="m256 455.515625c-7.289062 0-14.316406-2.640625-19.792969-7.4375-20.683593-18.085937-40.625-35.082031-58.21875-50.074219l-.089843-.078125c-51.582032-43.957031-96.125-81.917969-127.117188-119.3125-34.644531-41.804687-50.78125-81.441406-50.78125-124.742187 0-42.070313 14.425781-80.882813 40.617188-109.292969 26.503906-28.746094 62.871093-44.578125 102.414062-44.578125 29.554688 0 56.621094 9.34375 80.445312 27.769531 12.023438 9.300781 22.921876 20.683594 32.523438 33.960938 9.605469-13.277344 20.5-24.660157 32.527344-33.960938 23.824218-18.425781 50.890625-27.769531 80.445312-27.769531 39.539063 0 75.910156 15.832031 102.414063 44.578125 26.191406 28.410156 40.613281 67.222656 40.613281 109.292969 0 43.300781-16.132812 82.9375-50.777344 124.738281-30.992187 37.398437-75.53125 75.355469-127.105468 119.308594-17.625 15.015625-37.597657 32.039062-58.328126 50.167969-5.472656 4.789062-12.503906 7.429687-19.789062 7.429687zm-112.96875-425.523437c-31.066406 0-59.605469 12.398437-80.367188 34.914062-21.070312 22.855469-32.675781 54.449219-32.675781 88.964844 0 36.417968 13.535157 68.988281 43.882813 105.605468 29.332031 35.394532 72.960937 72.574219 123.476562 115.625l.09375.078126c17.660156 15.050781 37.679688 32.113281 58.515625 50.332031 20.960938-18.253907 41.011719-35.34375 58.707031-50.417969 50.511719-43.050781 94.136719-80.222656 123.46875-115.617188 30.34375-36.617187 43.878907-69.1875 43.878907-105.605468 0-34.515625-11.605469-66.109375-32.675781-88.964844-20.757813-22.515625-49.300782-34.914062-80.363282-34.914062-22.757812 0-43.652344 7.234374-62.101562 21.5-16.441406 12.71875-27.894532 28.796874-34.609375 40.046874-3.453125 5.785157-9.53125 9.238282-16.261719 9.238282s-12.808594-3.453125-16.261719-9.238282c-6.710937-11.25-18.164062-27.328124-34.609375-40.046874-18.449218-14.265626-39.34375-21.5-62.097656-21.5zm0 0" /></svg>
									<span><?= ($arPhoto['PROPERTY_LIKES_VALUE']) ?></span>
								</div>
							<? }
							if ($arParams['SHOW_COUNT_COMMENTS'] == 'Y') { ?>
								<div class="instagram__item-info-block <?= ($arParams['ICONS_COLOR'] ? ' instagram__item-info-block--' . $arParams['ICONS_COLOR'] : '') ?>">
									<svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="612px" height="612px" viewBox="0 0 612 612" style="enable-background:new 0 0 612 612;" xml:space="preserve">
										<path d="M401.625,325.125h-191.25c-10.557,0-19.125,8.568-19.125,19.125s8.568,19.125,19.125,19.125h191.25 c10.557,0,19.125-8.568,19.125-19.125S412.182,325.125,401.625,325.125z M439.875,210.375h-267.75 c-10.557,0-19.125,8.568-19.125,19.125s8.568,19.125,19.125,19.125h267.75c10.557,0,19.125-8.568,19.125-19.125 S450.432,210.375,439.875,210.375z M306,0C137.012,0,0,119.875,0,267.75c0,84.514,44.848,159.751,114.75,208.826V612 l134.047-81.339c18.552,3.061,37.638,4.839,57.203,4.839c169.008,0,306-119.875,306-267.75C612,119.875,475.008,0,306,0z M306,497.25c-22.338,0-43.911-2.601-64.643-7.019l-90.041,54.123l1.205-88.701C83.5,414.133,38.25,345.513,38.25,267.75 c0-126.741,119.875-229.5,267.75-229.5c147.875,0,267.75,102.759,267.75,229.5S453.875,497.25,306,497.25z" />
									</svg>
									<span><?= ($arPhoto['PROPERTY_COMMENTS_VALUE']) ?></span>
								</div>
							<? } ?>
						</div>
					<? } ?>

					<? if ($arParams['SHOW_DESCRIPTION'] == 'Y') {
						$text = $arPhoto['PREVIEW_TEXT'];
						if ($arPhoto['~DETAIL_TEXT']) {
							if ($text2 = base64_decode($arPhoto['~DETAIL_TEXT'])) {
								$text = $text2;
							}
						} ?>
						<div class="instagram__item-desc-holder">
							<div class="instagram__item-desc"><?= $text ?></div>
						</div>
					<? } ?>
					<? if ($arParams['SHOW_LINKS'] == 'Y') { ?>
						</a>
					<? } else { ?>
						</div>
					<? } ?>
				</div>
		<? } ?>
		</div>
	</div>
<? } ?>