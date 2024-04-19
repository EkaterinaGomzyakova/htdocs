<?$bAjaxMode = (isset($_POST["AJAX_REQUEST_INSTAGRAM"]) && $_POST["AJAX_REQUEST_INSTAGRAM"] == "Y");
if($bAjaxMode)
{
	require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
	$APPLICATION->SetTitle("");
	global $APPLICATION;
	\Bitrix\Main\Loader::includeModule("aspro.next");
}?>
<?$APPLICATION->IncludeComponent(
	"goodde:instagram",
	"main",
	Array(
		"ACCESS_TOKEN" => "IGQVJXOXJzaXU4amdPbzBvd1VXd2FRTE1JczY0UDdQMk9RSXY3MDhPaEw0cFhRSWhvQ3VDSm9wVjh6QTh0SU5VOHdja2d3UzlNS2V1SDBacVRlM3pXZAXhmVHpheTBpTzN0VmdIZA2xQVGhjMzVnZAUl6bwZDZD",
		"CACHE_TIME" => "36000", //10 hours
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
		"TITLE" => "@" . \COption::GetOptionString( "askaron.settings", "UF_INSTAGRAM_NAME"),
		"TITLE_LINK" => "https://www.instagram.com/". \COption::GetOptionString( "askaron.settings", "UF_INSTAGRAM_NAME") ."/",
		"USER_CODE" => \COption::GetOptionString( "askaron.settings", "UF_INSTAGRAM_NAME"),
		"VIEW_STYLE" => "slice"
	)
);?><br>