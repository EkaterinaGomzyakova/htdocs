<?php

namespace WL;

use Bitrix\Main\Loader;

class Order
{

    /**
     * Начисление бонусов за заказ
     * @param $orderID - ID заказа
     */
    public static function earnPoints($orderID)
    {
        Loader::includeModule('sale');
        $order = \Bitrix\Sale\Order::load($orderID);
        if (!$order->isPaid()) {
            return;
        }
        $propertyCollection = $order->getPropertyCollection();

        foreach ($propertyCollection as $prop) {
            if($prop->getField('CODE') == 'BONUSES_EARNED'){
                $bonusEarned = $prop->getValue();
                if (empty($bonusEarned)) {
                    $basket = $order->getBasket();
                    $sum = $basket->getBasePrice();
                    $points = round($sum / 100 * COUNT_BONUS_POINTS);
                    $prop->setValue($points);
                    \CSaleUserAccount::UpdateAccount($order->getField('USER_ID'), $points, 'RUB', 'Бонусы за заказ №'.$order->getId(), $order->getId(), '');
                    $order->save();
                }
            }
        }
    }
}