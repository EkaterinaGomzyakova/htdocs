<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

$arParams["POPUP_POSITION"] = (isset($arParams["POPUP_POSITION"]) && in_array($arParams["POPUP_POSITION"], array("left", "right"))) ? $arParams["POPUP_POSITION"] : "left";

foreach($arResult["ITEMS"] as $key => $arItem)
{
	if($arItem["CODE"]=="IN_STOCK"){
		sort($arResult["ITEMS"][$key]["VALUES"]);
		if($arResult["ITEMS"][$key]["VALUES"])
			$arResult["ITEMS"][$key]["VALUES"][0]["VALUE"]=$arItem["NAME"];
	}
}

if(($arResult['SEF_SET_FILTER_URL'] === $arResult['SEF_DEL_FILTER_URL']) && ($_REQUEST['ajax'] == false) && $GLOBALS['IS_FILTER_APPLIED']) {
	CHTTP::SetStatus("404 Not Found"); 
}

foreach($arResult['ITEMS'] as $key => $arItem) {
	usort($arResult['ITEMS'][$key]['VALUES'], function($a, $b) {
		return strnatcmp($a['VALUE'], $b['VALUE']);
	});
}