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
    public static function onPriceUpdate(Event $event)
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

    public static function onProductUpdate(Event $event)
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
}
