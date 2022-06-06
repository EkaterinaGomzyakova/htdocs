<?php

namespace WL;

use Bitrix\Main\Loader;

class OrderHandlers
{
    private static $hasChanged = false;

    public static function OnSaleOrderPaid(\Bitrix\Main\Event $event)
    {
        $order = $event->getParameter("ENTITY");

        \Bitrix\Main\Loader::includeModule('sale');

        Order::earnPoints($order);

        //Îòïğàâêà êóïîíà ïğè ïîêóïêå ñåğòèôèêàòà
        Order::sendCoupon($order);
    }

    public static function setPayedAndShipped(\Bitrix\Main\Event $event)
    {
        Loader::includeModule('wl.snailshop');
        $isNew = $event->getParameter("IS_NEW");
        $order = $event->getParameter("ENTITY");
        global $USER;
        if (!self::$hasChanged) {
            $isChange = false;
            $paymentCollection = $order->getPaymentCollection();
            if ($isNew) {
                if (SITE_ID == "s1") {
                    $obUser = new \CUser();
                    $obUser->Update($USER->GetID(), ['UF_CONSENT_PROCESSING' => 1]);
                    $propertyCollection = $order->getPropertyCollection();
                    foreach ($propertyCollection as $property) {
                        if ($property->getField('CODE') == "ORDER_CREATED_BY_BUYER") {
                            $property->setValue('Y');
                        }
                    }
                }

                $shipmentCollection = $order->getShipmentCollection()->getNotSystemItems();

                if ($order->getField('STATUS_ID') == "F") {

                    foreach ($paymentCollection as $payment) {
                        $payment->setPaid("Y");
                    }

                    foreach ($shipmentCollection as $shipment) {
                        $shipment->setField('DEDUCTED', 'Y');
                    }

                    $isChange = true;
                }

                if ($order->getField('STATUS_ID') == "N") {
                    $order->setField('RESPONSIBLE_ID', 1);
                    $isChange = true;
                }
            }

            if ($order->getField('CANCELED') == "Y") {
                if (!in_array($order->getField('STATUS_ID'), ["CE", "CA"])) { //If Status not Cancelled nor AutoCancelled

                    $order->setField('STATUS_ID', "CA"); //Set status Cancelled
                    $isChange = true;
                }
            }

            if (($order->getField('RESPONSIBLE_ID') == 1 || empty($order->getField('RESPONSIBLE_ID'))) && SnailShop::userIsStaff()) {
                if ($USER->getId() > 0) {
                    $order->setField('RESPONSIBLE_ID', $USER->getId());
                }
                $isChange = true;
            }

            $paymentCollection = $order->getPaymentCollection();

            $paidSum = $paymentCollection->getPaidSum();
            AddMessage2Log(['Update order', 'orderid: ' . $order->getId(), 'sumPad: ' . $paidSum, 'paymentCollectionSum: ' . $paymentCollection->getSum()]);
            if ($paidSum > 0) {
                $order->setFieldNoDemand('SUM_PAID', $paidSum);

                if ($paidSum == $paymentCollection->getSum()) {
                    $order->setFieldNoDemand('PAYED', 'Y');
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