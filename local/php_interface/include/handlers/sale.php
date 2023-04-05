<?php

namespace WL\Handlers;

use Bitrix\Main\Application;
use Bitrix\Main\Context;
use Bitrix\Main\Event;
use Bitrix\Main\EventResult;
use Bitrix\Main\Loader;
use Bitrix\Main\Web\Cookie;
use CUser;
use Exception;
use WL\Order;
use WL\SnailShop;
use Bitrix\Main\Diag;
use Bitrix\Sale;

class Sale
{
    /**
     * Происходит в самом начале процесса сохранения.
     * @param Event $event
     * @return void
     * @throws Exception
     */
    public function OnSaleOrderBeforeSaved(Event $event)
    {
        global $USER;
        Loader::includeModule('wl.snailshop');

        $order = $event->getParameter("ENTITY");
        $paymentCollection = $order->getPaymentCollection();
        $propertyCollection = $order->getPropertyCollection();
        $shipmentCollection = $order->getShipmentCollection()->getNotSystemItems();

        $orderId = $order->getId();
        $request = Context::getCurrent()->getRequest();

        if ($orderId == 0) {
            if (!$request->isAdminSection()) {

                $obUser = new CUser();
                $userId = $USER->GetID();
                if($userId > 0) {
                    $obUser->Update($userId, ['UF_CONSENT_PROCESSING' => 1]);

                    $dbBuyerStatistic = \Bitrix\Sale\Internals\BuyerStatisticTable::getList([
                        'select' => ['USER_ID'],
                        'count_total' => true,
                        'filter' => ['USER_ID' => $userId],
                        'limit' => 1
                    ]);

                    $userTotalOrderCount = $dbBuyerStatistic->getCount();

                    if($userTotalOrderCount == 0) {
                        foreach ($propertyCollection as $property) {
                            if ($property->getField('CODE') == "IS_FIRST_ORDER") {
                                $property->setValue('Y');
                            }
                        }
                    }
                }
                
                foreach ($propertyCollection as $property) {
                    if ($property->getField('CODE') == "ORDER_CREATED_BY_BUYER") {
                        $property->setValue('Y');
                    }

                    if ($property->getField('CODE') == 'UTM' && $request->getCookie('utm_source')) {
                        $property->setValue($request->getCookie('utm_source'));
                        Context::getCurrent()->getResponse()->addCookie(new Cookie('utm_source', '', time() - 86400));
                    }
                }
            }

            
            if ($order->getField('STATUS_ID') == "F") {
                foreach ($paymentCollection as $payment) {
                    $payment->setPaid("Y");
                }

                foreach ($shipmentCollection as $shipment) {
                    $shipment->setField('DEDUCTED', 'Y');
                }
            }

            if ($order->getField('STATUS_ID') == "N") {
                $order->setField('RESPONSIBLE_ID', 1);
            }
        }

        if ($order->getField('CANCELED') == "Y") {
            if (!in_array($order->getField('STATUS_ID'), ["CE", "CA"])) { //If Status not Cancelled nor AutoCancelled
                $order->setField('STATUS_ID', "CA"); //Set status Cancelled
            }
        }

        if (($order->getField('RESPONSIBLE_ID') == 1 || empty($order->getField('RESPONSIBLE_ID'))) && SnailShop::userIsStaff()) {
            if ($USER->getId() > 0) {
                $order->setField('RESPONSIBLE_ID', $USER->getId());
            }
        }

        $paidSum = $paymentCollection->getPaidSum();
        if ($paidSum > 0) {
            $order->setFieldNoDemand('SUM_PAID', $paidSum);

            if ($paidSum == $paymentCollection->getSum()) {
                $order->setFieldNoDemand('PAYED', 'Y');
            }
        }

        $event->addResult(new EventResult(EventResult::SUCCESS, $order));
    }

    /**
     * Происходит в конце сохранения, когда заказ и все связанные сущности уже сохранены.
     * @param Event $event
     * @return void
     * @throws Exception
     */
    function OnSaleOrderPaid(Event $event)
    {
        $order = $event->getParameter("ENTITY");
        Loader::includeModule('sale');
        Order::earnPoints($order);

        //Отправка купона при покупке сертификата
        Order::sendCoupon($order);
    }

    public static function OnSaleStatusOrder($ID, $arFields) {
        Diag\Debug::dumpToFile($ID, $varName = "ID", $fileName = "dump.log");
        Diag\Debug::dumpToFile($arFields, $varName = "arFields", $fileName = "dump.log");

        if ($arFields == "F") {
            $order = Sale\Order::load($ID);
        }
    }
}