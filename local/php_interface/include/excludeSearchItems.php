<?php

AddEventHandler("search", "BeforeIndex", ["ExcludeSearchItemsFromInactiveSections", "BeforeIndexHandler"]);
class ExcludeSearchItemsFromInactiveSections
{
    function BeforeIndexHandler($arFields) {
        if($arFields["MODULE_ID"] == "iblock" && $arFields["PARAM2"] == GOODS_IBLOCK_ID) {
            $dbSections = CIBlockElement::GetElementGroups($arFields['ITEM_ID']);
            while($arSection = $dbSections->Fetch()) {
                if($arSection['ID'] == 167) { //167 - Пробники
                    unset($arFields["BODY"]);
                    unset($arFields["TITLE"]);
                    return $arFields;
                }
            }
        }
    }
}