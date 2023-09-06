<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<?
global $isShowSale, $isShowCatalogSections, $isShowCatalogElements, $isShowMiddleAdvBottomBanner, $isShowBlog, $USER;
CModule::IncludeModule("wl.snailshop");
?>

<? $APPLICATION->IncludeComponent(
	"wl:flashsale",
	".default",
	[
		'XML_ID' => 'BANNER',
	]
); ?>


<div class="maxwidth-theme">
	<div class="visible-xs mobile-search">
		<? include($_SERVER['DOCUMENT_ROOT'] .  "/include/top_page/search.title.catalog.php"); ?>
	</div>

	<div class="move-to-catalog visible-xs visible-sm">
		<a class="btn btn-lg btn-default" href="/catalog/">Каталог</a>
		<a class="btn btn-lg btn-default" href="/promo/">Акции</a>
		<?/*<a class="btn btn-lg btn-default new_year" href="/catalog/new_year/"><span class="fa fa-tree"></span> Новый год</a>*/ ?>
		<a class="btn btn-lg btn-default" href="/info/brands/">Бренды</a>
		<? /*<a class="btn btn-lg btn-default" href="/promo/">Акции</a> */ ?>
	</div>
</div>

<div class="maxwidth-theme index-banner">
	<? global $USER; ?>
	<? $APPLICATION->IncludeComponent(
		"clanbeauty:roulete", 
		"", 
		[
			"IBLOCK_ID" => WL\Iblock::getIblockIDByCode("roulete"),
			"USER_ID" => $USER->getId(),
		],
		false
	); ?>

	<? $APPLICATION->IncludeComponent(
		"aspro:com.banners.next",
		"top_big_banners",
		array(
			"IBLOCK_TYPE" => "aspro_next_adv",
			"IBLOCK_ID" => "6",
			"TYPE_BANNERS_IBLOCK_ID" => "4",
			"SET_BANNER_TYPE_FROM_THEME" => "N",
			"NEWS_COUNT" => "10",
			"NEWS_COUNT2" => "4",
			"SORT_BY1" => "SORT",
			"SORT_ORDER1" => "ASC",
			"SORT_BY2" => "ID",
			"SORT_ORDER2" => "DESC",
			"PROPERTY_CODE" => array(
				0 => "TEXT_POSITION",
				1 => "TARGETS",
				2 => "TEXTCOLOR",
				3 => "URL_STRING",
				4 => "BUTTON1TEXT",
				5 => "BUTTON1LINK",
				6 => "BUTTON2TEXT",
				7 => "BUTTON2LINK",
				8 => "",
			),
			"CHECK_DATES" => "Y",
			"CACHE_GROUPS" => "N",
			"CACHE_TYPE" => "A",
			"CACHE_TIME" => "3600",
			"BANNER_TYPE_THEME" => "TOP",
			"BANNER_TYPE_THEME_CHILD" => "TOP_SMALL_BANNER",
			"COMPONENT_TEMPLATE" => "top_big_banners",
			"FILTER_NAME" => "arRegionLink",
			"CATALOG" => "/catalog/"
		),
		false
	); ?>
</div>

<div class="maxwidth-theme">
	<div class="move-to-catalog visible-xs visible-sm">
		<a class="btn social-btn social-btn-vk" target="_blank" href="https://vk.com/clanbeauty">VK</a>
		<a class="btn social-btn social-btn-tg" target="_blank" href="https://t.me/clanbeauty">TG</a>
		<a class="btn social-btn social-btn-ig" target="_blank" href="https://instagram.com/clanbeauty.ru/">Inst</a>
		<a class="btn social-btn social-btn-wa" target="_blank" href="https://api.whatsapp.com/send?phone=79202488898">WA</a>
	</div>
</div>
<hr>
<? if ($USER->isAdmin()) { ?>
	<div class="maxwidth-theme">
		<h3 class="mt-0">Подборки по типам кожи</h3>
		<? $APPLICATION->IncludeComponent(
			"bitrix:news.list",
			"skin-types",
			array(
				"DISPLAY_DATE" => "Y",
				"DISPLAY_NAME" => "Y",
				"DISPLAY_PICTURE" => "Y",
				"DISPLAY_PREVIEW_TEXT" => "Y",
				"AJAX_MODE" => "N",
				"IBLOCK_TYPE" => "aspro_next_content",
				"IBLOCK_ID" => "33",
				"NEWS_COUNT" => "20",
				"SORT_BY1" => "SORT",
				"SORT_ORDER1" => "ASC",
				"SORT_BY2" => "ID",
				"SORT_ORDER2" => "DESC",
				"FILTER_NAME" => "",
				"FIELD_CODE" => array("ID"),
				"PROPERTY_CODE" => array("DESCRIPTION"),
				"CHECK_DATES" => "Y",
				"DETAIL_URL" => "",
				"PREVIEW_TRUNCATE_LEN" => "",
				"ACTIVE_DATE_FORMAT" => "d.m.Y",
				"SET_TITLE" => "N",
				"SET_BROWSER_TITLE" => "N",
				"SET_META_KEYWORDS" => "N",
				"SET_META_DESCRIPTION" => "N",
				"SET_LAST_MODIFIED" => "N",
				"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
				"ADD_SECTIONS_CHAIN" => "N",
				"HIDE_LINK_WHEN_NO_DETAIL" => "N",
				"PARENT_SECTION" => "",
				"PARENT_SECTION_CODE" => "",
				"INCLUDE_SUBSECTIONS" => "Y",
				"CACHE_TYPE" => "A",
				"CACHE_TIME" => "36000",
				"CACHE_FILTER" => "Y",
				"CACHE_GROUPS" => "Y",
				"DISPLAY_TOP_PAGER" => "Y",
				"DISPLAY_BOTTOM_PAGER" => "Y",
				"PAGER_TITLE" => "",
				"PAGER_SHOW_ALWAYS" => "Y",
				"PAGER_TEMPLATE" => "",
				"PAGER_DESC_NUMBERING" => "Y",
				"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
				"PAGER_SHOW_ALL" => "Y",
				"PAGER_BASE_LINK_ENABLE" => "Y",
				"SET_STATUS_404" => "N",
				"SHOW_404" => "N",
				"MESSAGE_404" => "",
				"PAGER_BASE_LINK" => "",
				"PAGER_PARAMS_NAME" => "arrPager",
				"AJAX_OPTION_JUMP" => "N",
				"AJAX_OPTION_STYLE" => "N",
				"AJAX_OPTION_HISTORY" => "N",
				"AJAX_OPTION_ADDITIONAL" => ""
			)
		); ?>
	</div>
<? } ?>
<hr>
<? if ($isShowCatalogSections || $isShowCatalogElements || $isShowMiddleAdvBottomBanner) : ?>
	<div class="maxwidth-theme">
		<h1>Косметика</h1>
		<? include($_SERVER['DOCUMENT_ROOT'] .  "/include/mainpage/comp_catalog_hit.php"); ?>
		<? include($_SERVER['DOCUMENT_ROOT'] .  "/include/mainpage/comp_adv_middle.php"); ?>
	</div>
<? endif; ?>

<? if ($isShowSale) : ?>
	<div class="maxwidth-theme">
		<? include($_SERVER['DOCUMENT_ROOT'] . "/include/mainpage/comp_tizers.php"); ?>

		<? include($_SERVER['DOCUMENT_ROOT'] . "/include/mainpage/comp_catalog_sections.php"); ?>

		<? include($_SERVER['DOCUMENT_ROOT'] . "/include/mainpage/comp_articles.php"); ?>
	</div>
<? endif; ?>

<? if ($isShowBlog) : ?>
	<div class="maxwidth-theme">
		<? include($_SERVER['DOCUMENT_ROOT'] . "/include/mainpage/comp_blog.php"); ?>
	</div>
<? endif; ?>

<? include($_SERVER['DOCUMENT_ROOT'] . "/include/mainpage/comp_bottom_banners.php"); ?>

<div class="maxwidth-theme">
	<? global $arRegion, $isShowCompany; ?>
	<? if ($isShowCompany) : ?>
		<div class="company_bottom_block">
			<div class="row wrap_md">
				<div class="col-md-2 col-sm-2 hidden-xs img">
					<? include($_SERVER['DOCUMENT_ROOT'] . "/include/mainpage/company/front_img.php"); ?>
				</div>
				<div class="col-md-10 col-sm-10 big">
					<? if ($arRegion) : ?>
						<?= $arRegion['DETAIL_TEXT']; ?>
					<? else : ?>
						<? include($_SERVER['DOCUMENT_ROOT'] . "/include/mainpage/company/front_info.php"); ?>
					<? endif; ?>
				</div>
			</div>
		</div>
	<? endif; ?>
	<? include($_SERVER['DOCUMENT_ROOT'] . "/include/mainpage/comp_brands.php"); ?>

	<? // include($_SERVER['DOCUMENT_ROOT'] . "/include/mainpage/comp_instagram.php");
	?>
</div>