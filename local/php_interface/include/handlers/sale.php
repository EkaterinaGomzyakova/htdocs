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
        $ordeId = $order->getId();
        $request = Context::getCurrent()->getRequest();
        if ($ordeId == 0) {
            if (!$request->isAdminSection()) {
                $session = Application::getInstance()->getSession();
                $obUser = new CUser();
                $obUser->Update($USER->GetID(), ['UF_CONSENT_PROCESSING' => 1]);
                $propertyCollection = $order->getPropertyCollection();
                foreach ($propertyCollection as $property) {
                    if ($property->getField('CODE') == "ORDER_CREATED_BY_BUYER") {
                        $property->setValue('Y');
                    }

                    if ($property->getField('CODE') == 'UTM' && $request->getCookie('utm_source')) {
                        $property->setValue($request->getCookie('utm_source'));
                        Context::getCurrent()->getResponse()->addCookie(new Cookie('utm_source', '', time() - 3600));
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

        $paymentCollection = $order->getPaymentCollection();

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
}