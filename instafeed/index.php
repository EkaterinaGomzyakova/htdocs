<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
$APPLICATION->SetTitle("");
?>

<?$APPLICATION->IncludeComponent(
	"bitrix:rss.out",
	"main",
	Array(
		"CACHE_FILTER" => "N",
		"CACHE_GROUPS" => "Y",
		"CACHE_TIME" => "3600",
		"CACHE_TYPE" => "A",
		"COMPOSITE_FRAME_MODE" => "A",
		"COMPOSITE_FRAME_TYPE" => "AUTO",
		"FILTER_NAME" => "",
		"IBLOCK_ID" => "29",
		"IBLOCK_TYPE" => "goodde_instagram",
		"NUM_DAYS" => "30",
		"NUM_NEWS" => "30",
		"RSS_TTL" => "7200",
		"SECTION_CODE" => "",
		"SECTION_ID" => "",
		"SORT_BY1" => "CREATED",
		"SORT_BY2" => "ID",
		"SORT_ORDER1" => "DESC",
		"SORT_ORDER2" => "ASC",
		"YANDEX" => "N"
	)
);?>

<?
header('Content-type: application/rss+xml; charset=utf-8');