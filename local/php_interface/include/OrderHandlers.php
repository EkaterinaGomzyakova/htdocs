<?php
namespace WL;

class OrderHandlers
{
    private static $hasChanged = false;

    public static function OnSaleOrderPaid(\Bitrix\Main\Event $event){
        $order = $event->getParameter("ENTITY");
        Order::earnPoints($order);
    }

    public static function setPayedAndShipped(\Bitrix\Main\Event $event) {
        $isNew = $event->getParameter("IS_NEW");
        $order = $event->getParameter("ENTITY");
        global $USER;
        if(!self::$hasChanged){
            $isChange = false;
            if ($isNew) {
                if($order->getField('STATUS_ID') == "F") {
                    $shipmentCollection = $order->getShipmentCollection()->getNotSystemItems();
                    foreach($shipmentCollection as $shipment) {
                        $shipment->setField('DEDUCTED', 'Y');
                    }

                    $paymentCollection = $order->getPaymentCollection();
                    foreach($paymentCollection as $payment) {
                        $payment->setPaid("Y");
                    }
                    $isChange = true;
                }
            }

            if(!$order->getField('RESPONSIBLE_ID')) {
                global $USER;
                if($USER->getId() > 0){
                    $order->setField('RESPONSIBLE_ID', $USER->getId());
                }
                $isChange = true;
            }

            if($isChange){
                $order->save();
            }
        }

        self::$hasChanged = true;
    }
}