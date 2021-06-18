<?
foreach($arResult['ITEMS'] as $key => $arItem) {
    $arResult['ITEMS'][$key]['full-text'] = $arItem['ELEMENT']['DETAIL_TEXT'];
}