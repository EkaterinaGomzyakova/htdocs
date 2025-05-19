<?php
namespace Clanbeauty;

use Bitrix\Main\Diag\Debug;
use Bitrix\Main\Loader;
use CIBlockElement;
use CUtil;
use RuntimeException;
use WL\IblockUtils;

class CatalogHelpers
{
    public static function onSave($id)
    {
        if ($id > 0) {
            Loader::includeModule('iblock');
            $item = CIBlockElement::GetList(
                [],
                ['IBLOCK_ID' => GOODS_IBLOCK_ID, 'ID' => $id],
                false,
                false,
                ['ID', 'IBLOCK_ID', 'ACTIVE', 'PROPERTY_BRAND', 'PROPERTY_CML2_MANUFACTURER']
            )->fetch();

            //Автопривязка бренда
            try {
                $brandId = null;
                $brandName = trim($item['PROPERTY_CML2_MANUFACTURER_VALUE']);
                if ($brandName) {
                    $iblockId = IblockUtils::getIdByCode('aspro_next_brands');
                    if (!$iblockId) {
                        throw new RuntimeException('Инфоблок Бренды не найден');
                    }

                    $filter = [
                        '=IBLOCK_ID' => IblockUtils::getIdByCode('aspro_next_brands'),
                        'NAME' => $brandName,
                    ];
                    $brand = CIBlockElement::GetList(arFilter: $filter, arNavStartParams: ['nTopCount' => 1])->fetch();
                    if($brand){
                        $brandId = $brand['ID'];
                    } else {
                        $element = new CIBlockElement();
                        $brandId = $element->Add(
                            arFields: [
                                'IBLOCK_ID' => $iblockId,
                                'NAME'      => $brandName,
                                'CODE'      => CUtil::translit(str: $brandName, lang: 'ru'),
                            ]
                        );

                        if (!$brandId) {
                            throw new RuntimeException($element->LAST_ERROR);
                        }
                    }
                }

                CIBlockElement::SetPropertyValuesEx(
                    ELEMENT_ID: $id,
                    IBLOCK_ID: GOODS_IBLOCK_ID,
                    PROPERTY_VALUES: ['BRAND' => $brandId]
                );
            }catch (\Throwable $exception){
                Debug::writeToFile([
                    'message' => $exception->getMessage()
                ]);
            }

            //Активация/деактивация брендов
            if ($item['ACTIVE'] == 'Y') {
                $el = new CIBlockElement();
                $el->Update($item['PROPERTY_BRAND_VALUE'], ['ACTIVE' => 'Y']);
            } else {
                $filter = [
                    'IBLOCK_ID' => GOODS_IBLOCK_ID,
                    'PROPERTY_BRAND' => $item['PROPERTY_BRAND_VALUE'],
                    'ACTIVE' => 'Y'
                ];

                $cnt = CIBlockElement::GetList([], $filter, [], false, ['ID']);
                if ($cnt == 0) {
                    $el = new CIBlockElement();
                    $el->Update($item['PROPERTY_BRAND_VALUE'], ['ACTIVE' => 'N']);
                }
            }
            return true;
        } else {
            return false;
        }
    }
}