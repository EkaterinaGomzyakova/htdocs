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
		"ACCESS_TOKEN" => "",
		"CACHE_TIME" => "3600",
		"CACHE_TYPE" => "A",
		"ELEMENTS_PER_LINE" => "4",
		"EQUAL" => "4",
		"FIRST_IS_BIG" => "N",
		"ICONS_COLOR" => "white",
		"ICONS_POSITION" => "bottom",
		"SHOW_COUNT_COMMENTS" => "Y",
		"SHOW_COUNT_LIKES" => "Y",
		"SHOW_DESCRIPTION" => "N",
		"SHOW_LINKS" => "Y",
		"SORT" => "CREATED",
		"TITLE" => "@clanbeauty.ru",
		"TITLE_LINK" => "https://www.instagram.com/clanbeauty.ru/",
		"USER_CODE" => "clanbeauty.ru",
		"VIEW_STYLE" => "slice"
	)
);?><br>