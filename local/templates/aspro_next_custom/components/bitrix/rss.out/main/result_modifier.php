<?
foreach($arResult["ITEMS"] as $key=>$arItem){
	$arTmpYear = explode(' ', $arItem["ELEMENT"]["ACTIVE_FROM"]);
	$year = explode('.', $arTmpYear[0]);
	$arResult["ITEMS"][$key]["link"] = str_replace('#YEAR#', $year[2], $arItem["link"]);
}

//convert to UTF
// array_walk_recursive($arResult, function(&$item, $key){
// 	if(!mb_detect_encoding($item, 'utf-8', true)){
// 		$item = \Bitrix\Main\Text\Encoding::convertEncoding($item, "windows-1251", "utf-8");
// 	}
// });