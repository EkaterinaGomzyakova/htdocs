<?$bAjaxMode = (isset($_POST["AJAX_REQUEST_INSTAGRAM"]) && $_POST["AJAX_REQUEST_INSTAGRAM"] == "Y");
if($bAjaxMode)
{
	require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
	$APPLICATION->SetTitle("");
	global $APPLICATION;
	\Bitrix\Main\Loader::includeModule("aspro.next");
}?><?$APPLICATION->IncludeComponent(
	"goodde:instagram",
	"main",
	Array(
		"ACCESS_TOKEN" => "IGQVJXQ29wUlVXOTVwbjMxWS04dHFSOFpmeC1wMzh1cXdsQXFsb0FHSmJYNHBMTFBPYmRUaTBUeDJTU01ua3gtb0sxUFFRdW1CLUNoQVBBR0g4RThaYlk0TGNrOXZA5cGdCaHR6b1B5YmZAyQnhWVE5DYwZDZD",
		"CACHE_TIME" => "7200",
		"CACHE_TYPE" => "A",
		"COMPOSITE_FRAME_MODE" => "A",
		"COMPOSITE_FRAME_TYPE" => "AUTO",
		"ELEMENTS_PER_LINE" => "4",
		"EQUAL" => "4",
		"FILTER_TAGS" => array(""),
		"FIRST_IS_BIG" => "N",
		"ICONS_COLOR" => "white",
		"ICONS_POSITION" => "bottom",
		"SAVE_IMAGE" => "Y",
		"SHOW_COUNT_COMMENTS" => "N",
		"SHOW_COUNT_LIKES" => "N",
		"SHOW_DESCRIPTION" => "N",
		"SHOW_LINKS" => "Y",
		"SORT" => "CREATED",
		"TITLE" => "@clanbeauty.ru",
		"TITLE_LINK" => "https://www.instagram.com/clanbeauty.ru/",
		"USER_CODE" => "clanbeauty.ru",
		"VIEW_STYLE" => "slice"
	)
);?><br>