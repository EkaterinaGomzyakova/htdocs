<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<? global $isShowSale, $isShowCatalogSections, $isShowCatalogElements, $isShowMiddleAdvBottomBanner, $isShowBlog; ?>
<div class="maxwidth-theme">

	<div class="visible-xs mobile-search">
		<? include($_SERVER['DOCUMENT_ROOT'] .  "/include/top_page/search.title.catalog.php"); ?>
	</div>

	<div class="move-to-catalog visible-xs visible-sm">
		<a class="btn btn-lg btn-default" href="/catalog/">Перейти в каталог</a>
		<a class="btn btn-lg btn-default" href="/info/brands/">Бренды</a>
	</div>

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
<hr>

<? if ($isShowCatalogSections || $isShowCatalogElements || $isShowMiddleAdvBottomBanner) : ?>
	<div class="maxwidth-theme">
		<? include($_SERVER['DOCUMENT_ROOT'] .  "/include/mainpage/comp_catalog_hit.php"); ?>
		<? include($_SERVER['DOCUMENT_ROOT'] .  "/include/mainpage/comp_adv_middle.php"); ?>
	</div>
<? endif; ?>

<? if ($isShowSale) : ?>
	<div class="maxwidth-theme">
		<? include($_SERVER['DOCUMENT_ROOT'] . "/include/mainpage/comp_tizers.php"); ?>

		<? include($_SERVER['DOCUMENT_ROOT'] . "/include/mainpage/comp_catalog_sections.php"); ?>

		<? include($_SERVER['DOCUMENT_ROOT'] . "/include/mainpage/comp_news_akc.php"); ?>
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

	<?// include($_SERVER['DOCUMENT_ROOT'] . "/include/mainpage/comp_instagram.php");?>
</div>