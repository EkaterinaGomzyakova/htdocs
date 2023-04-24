<?php


namespace WL\Handlers;


use Bitrix\Catalog\PriceTable;
use Bitrix\Catalog\ProductTable;
use Bitrix\Main\Event;
use CEventLog;
use Exception;
use WL\HistoryPrice;

class Catalog
{
    /**
     * Событие изменения цены продукта
     * @param \Bitrix\Main\Event $event
     */
    public function onPriceUpdate(Event $event)
    {
        $id = $event->getParameter('id');
        try {
            $price = PriceTable::getList(['filter' => ['ID' => $id['ID']]])->fetch();
            if(!empty($price)) {
                HistoryPrice::add($price['PRODUCT_ID'], $price['PRICE'], $price['CATALOG_GROUP_ID'], $id['ID']);
            }
        } catch (Exception $exception) {
            CEventLog::Add([
                'SEVERITY' => 'ERROR',
                'AUDIT_TYPE_ID' => 'WL',
                'MODULE_ID' => '',
                'ITEM_ID' => $id['ID'],
                'DESCRIPTION' => $exception->getMessage(),
            ]);
        }
    }

    public function onProductUpdate(Event $event)
    {
        $id = $event->getParameter('id');
        try {
            $product = ProductTable::getList([
                'filter' => ['ID' => $id]
            ])->fetch();
            if ($product) {
                HistoryPrice::add($product['ID'], $product['PURCHASING_PRICE'] ?? 0, 0);
            }
        } catch (Exception $exception) {
            CEventLog::Add([
                'SEVERITY' => 'ERROR',
                'AUDIT_TYPE_ID' => 'WL',
                'MODULE_ID' => '',
                'ITEM_ID' => $id['ID'],
                'DESCRIPTION' => $exception->getMessage(),
            ]);
        }
    }

    /**
     * Метод получает товар по его торговому предложению
     *
     * @param $skuId - id торгового предложения
     * @return array - массив полей товара
     */
    public static function getProductBySku($skuId, $code = GIFT_CERTIFICATE_CODE)
    {
        $arResult = [];

        $arSku = \CIBlockElement::GetList(
            [],
            [
                'IBLOCK_ID' => SKU_IBLOCK_ID,
                'ID' => $skuId
            ],
            false,
            false,
            [
                'ID',
                'PROPERTY_CML2_LINK',
            ]
        )->Fetch();

        if (!empty($arSku['PROPERTY_CML2_LINK_VALUE'])) {
            $filter = [
                'IBLOCK_ID' => GOODS_IBLOCK_ID,
                'ID' => $arSku['PROPERTY_CML2_LINK_VALUE']
            ];
            if (!empty($filter)) {
                $filter['CODE'] = $code;
            }

            $arProduct = \CIBlockElement::GetList(
                [],
                $filter,
                false,
                false,
                [
                    'ID','IBLOCK_ID', 'PROPERTY_CML2_ARTICLE', 'PROPERTY_GIFT_CERTIFICATE',
                    'PROPERTY_MORE_PHOTO', 'PROPERTY_BRAND',
                ]
            )->Fetch();

            $arResult = !empty($arProduct) ? $arProduct : [];
        }

        return $arResult;
    }
}
