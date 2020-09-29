<?php

namespace WL;

use Bitrix\Main\Loader;

class Order
{

    private static $odrerChanged = false;
    /**
     * Начисление бонусов за заказ
     * @param $orderID - ID заказа
     */
    public static function earnPoints(\Bitrix\Sale\Order $order)
    {
        Loader::includeModule('sale');
        if (!$order->isPaid()) {
            return;
        }
        if (!self::$odrerChanged) {
            $propertyCollection = $order->getPropertyCollection();

            foreach ($propertyCollection as $prop) {
                if ($prop->getField('CODE') == 'BONUSES_EARNED') {
                    $bonusEarned = $prop->getValue();
                    if (empty($bonusEarned)) {
                        $basket = $order->getBasket();
                        $sum = $basket->getBasePrice();
                        $points = round($sum / 100 * COUNT_BONUS_POINTS);
                        $prop->setValue($points);
                        \CSaleUserAccount::UpdateAccount($order->getField('USER_ID'), $points, 'RUB', 'Бонусы за заказ №' . $order->getId(), $order->getId(), '');
                        self::$odrerChanged = true;
                        $order->save();
                    }
                }
            }
        }
    }
}