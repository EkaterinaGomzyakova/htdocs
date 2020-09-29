<?php

namespace WL;

use Bitrix\Main\Loader;

class OrderHandlers
{
    private static $hasChanged = false;

    public static function onBeforeAddCheck(\Bitrix\Main\Event $event){
//        $check = $event->getParameter("ENTITY");
        AddMessage2Log($event);
    }

    public static function OnSaleOrderPaid(\Bitrix\Main\Event $event)
    {
        $order = $event->getParameter("ENTITY");
        Order::earnPoints($order);
    }

    public static function setPayedAndShipped(\Bitrix\Main\Event $event)
    {
        Loader::includeModule('wl.snailshop');
        $isNew = $event->getParameter("IS_NEW");
        $order = $event->getParameter("ENTITY");
        global $USER;
        if (!self::$hasChanged) {
            $isChange = false;
            if ($isNew) {
                $shipmentCollection = $order->getShipmentCollection()->getNotSystemItems();
                $paymentCollection = $order->getPaymentCollection();

                if ($order->getField('STATUS_ID') == "F") {
                    foreach ($shipmentCollection as $shipment) {
                        $shipment->setField('DEDUCTED', 'Y');
                    }

                    foreach ($paymentCollection as $payment) {
                        $payment->setPaid("Y");
                    }

                    $isChange = true;
                }

                if ($order->getField('STATUS_ID') == "N") {
                    $order->setField('RESPONSIBLE_ID', 1);
                    if (in_array($USER->GetId(), [1, 10])) {
                        foreach ($shipmentCollection as $shipment) {
                            $shipment->setField('DEDUCTED', 'Y');
                        }
                    }

                    $isChange = true;
                }

            }

            if (($order->getField('RESPONSIBLE_ID') == 1 || empty($order->getField('RESPONSIBLE_ID'))) && SnailShop::userIsStaff()) {
                if ($USER->getId() > 0) {
                    $order->setField('RESPONSIBLE_ID', $USER->getId());
                }
                $isChange = true;
            }

            if ($isChange) {
                self::$hasChanged = true;
                $order->save();
            }
        }

    }
}