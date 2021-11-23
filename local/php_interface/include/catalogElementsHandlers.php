<?
AddEventHandler("iblock", "OnAfterIBlockElementAdd", "setNoveltyFlag");

function setNoveltyFlag($arFields) {
    if($arFields['ID'] > 0 && $arFields['IBLOCK_ID'] == GOODS_IBLOCK_ID) {
        $arProperty['HIT'][] = CATALOG_NOVELTY_ACTION_VALUE_ID;
        CIBlockElement::SetPropertyValuesEx($arFields['ID'], GOODS_IBLOCK_ID, $arProperty);
        \Bitrix\Iblock\PropertyIndex\Manager::updateElementIndex(GOODS_IBLOCK_ID, $arFields['ID']);
    }
}