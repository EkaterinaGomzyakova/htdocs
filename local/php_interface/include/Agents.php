<?php

namespace WL;

use Bitrix\Main\Loader;

class Agents
{
    /**
     * Автоотмена заказов старше 1 часа
     * @return string
     */
    public static function autoCancelOrders($hour = 1)
    {
        Loader::includeModule('sale');

        $orders = \Bitrix\Sale\Order::loadByFilter([
            'filter' => [
                '<=DATE_INSERT' => date('d.m.Y H:i:s', strtotime('-'.$hour.' hour')),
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
        return "\WL\Agents::autoCancelOrders(".$hour.");";
    }

    public static function RecalculateDiscounts(){
        CalculateDiscountProperty();
        return "\WL\Agents::RecalculateDiscounts();";
    }
}