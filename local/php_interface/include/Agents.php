<?php

namespace WL;

use Bitrix\Main\Loader;

class Agents
{
    /**
     * Автоотмена заказов старше 1 часа
     * @return string
     */
    public static function autoCancelOrders()
    {
        Loader::includeModule('sale');

        $orders = \Bitrix\Sale\Order::loadByFilter([
            'filter' => [
                '<=DATE_INSERT' => date('d.m.Y H:i:s', strtotime('-1 hour')),
                'PAYED' => 'N',
                'STATUS_ID' => 'N'
            ],
            'order' => ['ID' => 'DESC'],
        ]);
        foreach ($orders as $order) {
            $order->setField('STATUS_ID', 'CE');
            $order->setField('CANCELED', 'Y');
            $order->save();
        }
        return "\WL\Agents::autoCancelOrders();";
    }
}