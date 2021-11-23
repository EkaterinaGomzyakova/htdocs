<?php


namespace Clanbeauty;


class IblockHandlers
{
    function OnAfterIBlockElementUpdate(&$arFields)
    {
        switch ($arFields['IBLOCK_ID']){
            case GOODS_IBLOCK_ID:
                CatalogHelpers::onSave($arFields['ID']);
                break;
        }
    }

    function OnAfterIBlockElementAdd(&$arFields)
    {
        switch ($arFields['IBLOCK_ID']){
            case GOODS_IBLOCK_ID:
                CatalogHelpers::onSave($arFields['ID']);
                break;
        }
    }
}