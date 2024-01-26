<?php

AddEventHandler("search", "BeforeIndex", ["ExcludeSearchItemsFromInactiveSections", "BeforeIndexHandler"]);
class ExcludeSearchItemsFromInactiveSections
{
    public static function BeforeIndexHandler($arFields) {
        if($arFields["MODULE_ID"] == "iblock" && $arFields["PARAM2"] == GOODS_IBLOCK_ID) {
            $dbSections = CIBlockElement::GetElementGroups($arFields['ITEM_ID']);
            while($arSection = $dbSections->Fetch()) {
                if($arSection['ID'] == 167) { //167 - Пробники
                    unset($arFields["BODY"]);
                    unset($arFields["TITLE"]);
                    return $arFields;
                }
            }

            $arItem = CIBlockElement::GetList([], ['IBLOCK_ID' => GOODS_IBLOCK_ID, 'ID' => $arFields['ITEM_ID']], false, false, ['ID', 'IBLOCK_ID', 'PROPERTY_VOLUME'])->Fetch();
            if(!empty($arItem['PROPERTY_VOLUME_VALUE'])) {
                $arFields['TITLE'] .= ' ' . $arItem['PROPERTY_VOLUME_VALUE'];
                return $arFields;
            }
        }
    }
}