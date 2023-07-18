<?php


namespace Clanbeauty;


class IblockHandlers
{
    public static function OnAfterIBlockElementUpdate(&$arFields)
    {
        switch ($arFields['IBLOCK_ID']){
            case GOODS_IBLOCK_ID:
                CatalogHelpers::onSave($arFields['ID']);
                break;
        }
    }

    public static function OnAfterIBlockElementAdd(&$arFields)
    {
        switch ($arFields['IBLOCK_ID']){
            case GOODS_IBLOCK_ID:
                CatalogHelpers::onSave($arFields['ID']);
                break;
        }
    }
}