<?php

namespace WL\Handlers;

use Bitrix\Main\Application;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Context;
use Bitrix\Main\Event;
use Bitrix\Main\EventResult;
use Bitrix\Main\Loader;
use Bitrix\Main\Web\Cookie;
use CSaleDiscount;
use CSaleUserAccount;
use CUser;
use Exception;
use WL\Order;
use WL\SnailShop;
use Bitrix\Sale as BitrixSale;

class Sale
{
    private static $deliveryBousesAdded = false;

    /**
     * Происходит в самом начале процесса сохранения.
     * @param Event $event
     * @return void
     * @throws Exception
     */
    public static function OnSaleOrderBeforeSaved(Event $event)
    {
        global $USER;
        Loader::includeModule('wl.snailshop');

        $order = $event->getParameter("ENTITY");
        $paymentCollection = $order->getPaymentCollection();
        $propertyCollection = $order->getPropertyCollection();
        $shipmentCollection = $order->getShipmentCollection()->getNotSystemItems();

        $orderId = $order->getId();
        $request = Context::getCurrent()->getRequest();

        $userStoreId = SnailShop::getUserStoreId();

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

                $defaultStore = SnailShop::getDefaultStore();

                foreach ($shipmentCollection as $shipment) {
                    if($userStoreId != $defaultStore['ID']) {
                        $shipmentItemCollection = $shipment->getShipmentItemCollection();
                        foreach($shipmentItemCollection as $shipmentItem) {	
                            $storeItemCollection = $shipmentItem->getShipmentItemStoreCollection();
                            foreach($storeItemCollection as $storeItem) {
                                $storeItem->setField('STORE_ID', $userStoreId);
                            }
                        }
                    }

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
    public static function OnSaleOrderPaid(Event $event)
    {
        $order = $event->getParameter("ENTITY");
        Loader::includeModule('sale');
        Order::earnPoints($order);

        //Отправка купона при покупке сертификата
        Order::sendCoupon($order);
    }

    public static function OnSaleStatusOrder($orderID, $statusID) {
        if ($statusID == "F") {
            $referalActive = Option::get('wl.snailshop', 'referal_is_active');
            $referalXmlIDBasketRule = Option::get('wl.snailshop', 'referal_xml_id_basket_rule');

            if ($referalActive === "Y" && !empty($referalXmlIDBasketRule)) {
                $dbResultBasketRules = CSaleDiscount::GetList(
                    ["SORT" => "ASC"],
                    [
                        "XML_ID" => $referalXmlIDBasketRule,
                        "ACTIVE" => "Y",
                    ],
                    false,
                    false,
                    ["ID"]
                );

                if ($arResultBasketRule = $dbResultBasketRules->Fetch()) {
                    $idReferalBasketRule = $arResultBasketRule["ID"];
                }
                if ($idReferalBasketRule > 0) {
                    $order = BitrixSale\Order::load($orderID);
                    $orderPaidSum = $order->getSumPaid();

                    $discountData = $order->getDiscount()->getApplyResult();
                    $referalNumberPoints = Option::get('wl.snailshop', 'referal_number_points');
                    $referalMinimumOrderAmount = Option::get('wl.snailshop', 'referal_minimum_order_amount');

                    if ($orderPaidSum >= $referalMinimumOrderAmount) {
                        foreach ($discountData['COUPON_LIST'] as $coupon) {
                            if ($coupon['DATA']['DISCOUNT_ID'] == $idReferalBasketRule) {
                                $descriptionForUpdateAccount = 'Начисление бонусных по купону ' . $coupon['DATA']['COUPON'];
                                $couponPrefix = '';
                                $userId = 0;
                                list($couponPrefix, $userId) = explode("-", $coupon['DATA']['COUPON']);
                                if($couponPrefix == "REF" && intval($userId) > 0) {
                                    CSaleUserAccount::UpdateAccount(
                                        $userId,
                                        $referalNumberPoints,
                                        "RUB",
                                        $descriptionForUpdateAccount,
                                        $orderID
                                    );
                                }
                            }
                        }
                    }
                }
            }
        }
    }

    public static function AddBonusesForOrderDelivery(\Bitrix\Main\Event $event) {
        $bonusPointsFromOrderDeliveryAmount = Option::get('wl.snailshop', 'bonus_points_from_order_delivery_amount');
        $bonusPointsFromOrderDeliveryAmountMinOrderSum = Option::get('wl.snailshop', 'bonus_points_from_order_delivery_amount_min_order_sum');
        $bonusPointsFromOrderDeliveryAmountDateBeginning = strtotime(Option::get('wl.snailshop', 'bonus_points_from_order_delivery_amount_date_beginning'));
        $bonusPointsFromOrderDeliveryAmountDateEnd = strtotime(Option::get('wl.snailshop', 'bonus_points_from_order_delivery_amount_date_end'));

        $today = strtotime(date("d.m.y"));
        $order = $event->getParameter("ENTITY");
        $oldValues = $event->getParameter("VALUES");

        if(!$order->getField('PAYED') || !$oldValues['PAYED'] || !(($order->getField('PAYED')=='Y') && ($oldValues['PAYED']=='N')) && self::$deliveryBousesAdded) {
            return;
        }

        if ($bonusPointsFromOrderDeliveryAmount == "Y" && $today >= $bonusPointsFromOrderDeliveryAmountDateBeginning && $today <= $bonusPointsFromOrderDeliveryAmountDateEnd) {

            $orderPrice = $order->getPrice();
            $orderDeliveryPrice = $order->getDeliveryPrice();
            $orderPriceWithoutDelivery = $orderPrice - $orderDeliveryPrice;

            if($orderPriceWithoutDelivery >= $bonusPointsFromOrderDeliveryAmountMinOrderSum && $order->getSumPaid() == $order->getPrice() && $orderDeliveryPrice != 0) {
                $descriptionForUpdateAccount = "Начислять бонусные баллы равные сумме доставки заказа";

                CSaleUserAccount::UpdateAccount(
                    $order->getUserId(),
                    $orderDeliveryPrice,
                    "RUB",
                    $descriptionForUpdateAccount,
                    $order->getId()
                );

                self::$deliveryBousesAdded = true;
            }
        }
    }
}