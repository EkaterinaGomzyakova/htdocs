<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

$arSymbolsEn = [];
$arSymbolsRu = [];
foreach(range('A','Z') as $a) {
    $arSymbolsEn[$a] = 0;
}
foreach(range('À','ß') as $a) {
    $arSymbolsRu[$a] = 0;
}
foreach($arResult['ITEMS'] as $key => &$arItem){
    if($arItem['IBLOCK_SECTION_ID'] && $arItem['PREVIEW_PICTURE']){
        $arSectionsIDs[] = $arItem['IBLOCK_SECTION_ID'];
    }
    $arItem['FIRST_SYMBOL_NAME'] = strtoupper($arItem['NAME'][0]);
    if(isset($arSymbolsEn[$arItem['FIRST_SYMBOL_NAME']])){
        $arSymbolsEn[$arItem['FIRST_SYMBOL_NAME']]++;
    }
    if(isset($arSymbolsRu[$arItem['FIRST_SYMBOL_NAME']])){
        $arSymbolsRu[$arItem['FIRST_SYMBOL_NAME']]++;
    }
}
$arResult['SYMBOLS_NAV_EN'] = $arSymbolsEn;
$arResult['SYMBOLS_NAV_RU'] = $arSymbolsRu;
//dump($arResult);
?>
