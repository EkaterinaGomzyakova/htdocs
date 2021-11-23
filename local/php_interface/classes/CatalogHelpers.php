<?php


namespace Clanbeauty;


use Bitrix\Main\Diag\Debug;
use Bitrix\Main\Loader;

class CatalogHelpers
{
    public static function onSave($id)
    {
        if ($id > 0) {
            Debug::writeToFile($id);
            Loader::includeModule('iblock');
            $item = \CIBlockElement::GetList(
                [],
                ['IBLOCK_ID' => GOODS_IBLOCK_ID, 'ID' => $id],
                false,
                false,
                ['ID', 'IBLOCK_ID', 'ACTIVE', 'PROPERTY_BRAND']
            )->fetch();

            //Активация/деактивация брендов
            if ($item['ACTIVE'] == 'Y') {
                $el = new \CIBlockElement();
                $el->Update($item['PROPERTY_BRAND_VALUE'], ['ACTIVE' => 'Y']);
            } else {
                $filter = [
                    'IBLOCK_ID' => GOODS_IBLOCK_ID,
                    'PROPERTY_BRAND' => $item['PROPERTY_BRAND_VALUE'],
                    'ACTIVE' => 'Y'
                ];

                $cnt = \CIBlockElement::GetList([], $filter, [], false, ['ID']);
                if ($cnt == 0) {
                    $el = new \CIBlockElement();
                    $el->Update($item['PROPERTY_BRAND_VALUE'], ['ACTIVE' => 'N']);
                }
            }
            return true;
        } else {
            return false;
        }
    }
}