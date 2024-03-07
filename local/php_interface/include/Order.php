<?php

namespace WL;

use Bitrix\Main\Application;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;
use SnailShop\Controller\GenerateCertificate;
use WL\Handlers\Catalog;

class Order
{

    private static $orderChanged = false;

    private static $orderDeliveryBonusesEnrolled = false;

    /**
     * Установить склад отгрузки для товаров.
     * После выполнения метода следует вызывать $shipmentCollection->save();
     */
    public static function setShipmentItemStore(\Bitrix\Sale\ShipmentCollection $shipmentCollection, int $storeId)
    {
        if (empty($shipmentCollection) || !$storeId) {
            return false;
        }

        Loader::includeModule('sale');

        foreach ($shipmentCollection->getNotSystemItems() as $shipment) {
            $shipment->setStoreId($storeId);

            $shipmentItemCollection = $shipment->getShipmentItemCollection();

            foreach ($shipmentItemCollection as $shipmentItem) {
                $storeItemCollection = $shipmentItem->getShipmentItemStoreCollection();
                if ($storeItemCollection->isEmpty()) {
                    $basketItem = $shipmentItem->getBasketItem();

                    $storeItem = $storeItemCollection->createItem($basketItem);
                    $storeItem->setFields([
                        'STORE_ID' => $storeId,
                        'QUANTITY' => $shipmentItem->getField('QUANTITY'),
                    ]);
                }
            }
        }
    }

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
        if (!self::$orderChanged) {
            $propertyCollection = $order->getPropertyCollection();

            foreach ($propertyCollection as $prop) {
                if ($prop->getField('CODE') == 'BONUSES_EARNED') {
                    $bonusEarned = $prop->getValue();
                    if (empty($bonusEarned)) {
                        $basket = $order->getBasket();
                        $sum = $basket->getBasePrice();
                        $points = ceil($sum / 100 * COUNT_BONUS_POINTS);
                        $prop->setValue($points);
                        \CSaleUserAccount::UpdateAccount($order->getField('USER_ID'), $points, 'RUB', 'Бонусы за заказ №' . $order->getId(), $order->getId(), '');
                        self::$orderChanged = true;
                        $order->save();
                    }
                }
            }
        }
    }

    private static function getProductPropPdfId(int $iblockId): ?int
    {
        if ($arFields = \CIBlockPropertyEnum::GetList(
                arFilter: [
                    'IBLOCK_ID' => $iblockId,
                    'CODE' => 'GIFT_CERTIFICATE_PRINT',
                    'XML_ID' => 'pdf'
                ]
            )->Fetch()
        ) {
            return (int) $arFields['ID'];
        }
        return null;
    }


    public static function sendCoupon(\Bitrix\Sale\Order $order)
    {
        if ($order->isPaid()) {
            $basketItems = $order->getBasket()->getBasketItems();

            // Список продуктов
            $products = [];
            $dbProducts = \CIBlockElement::GetList(
                arFilter: [
                    'ID' => array_map(fn($obItem) => $obItem->getProductId(), $basketItems)
                ],
                arSelectFields: [
                    'ID',
                    'IBLOCK_ID',
                    'PROPERTY_GIFT_CERTIFICATE',
                    'PROPERTY_DESIGN',
                    'DETAIL_PICTURE',
                    'PREVIEW_PICTURE',
                    'PROPERTY_GIFT_CERTIFICATE_PRINT'
                ]
            );
            while ($arFields = $dbProducts->fetch()) {
                $arFields['DETAIL_PICTURE'] = $arFields['DETAIL_PICTURE']
                    ? (int) $arFields['DETAIL_PICTURE']
                    : null;
                $arFields['PREVIEW_PICTURE'] = $arFields['PREVIEW_PICTURE']
                    ? (\CFile::GetFileArray($arFields['PREVIEW_PICTURE'])['SRC'] ?? '')
                    : '';
                $products[$arFields['ID']] = $arFields;
            }

            /** @var \Bitrix\Sale\BasketItem $basketItem */
            foreach ($basketItems as $basketItem) {
                $product = $products[$basketItem->getProductId()];

                $propPdfId ??= self::getProductPropPdfId($product['IBLOCK_ID']);

//                dump('----------------', $product);

                if ($product['PROPERTY_GIFT_CERTIFICATE_VALUE'] > 0) {
                    $basketPropertyCollection = $basketItem->getPropertyCollection();
                    $props = $basketPropertyCollection->getPropertyValues();

//                    $quantity = (int) $basketItem->getQuantity();
//                    dump($props);

                    $certificateTemplateData = GenerateCertificate::getCertificateTemplateData(
                        defaultPictureId: $product['DETAIL_PICTURE'],
                        designXmlId: $product['PROPERTY_DESIGN_VALUE'] ?: null
                    );

                    $user = \Bitrix\Main\UserTable::getList([
                        'filter' => ['ID' => $order->getUserId()],
                        'select' => ['ID', 'EMAIL', 'PERSONAL_PHONE']
                    ])->fetch();
                    $couponSum = number_format($basketItem->getBasePrice(), 0, '.', ' ');

                    /*if (isset($props['COUPON'])) {
                        $certificateTemplateData['TEXT']['COUPON']['VALUE'] = $props['COUPON']['VALUE'];
                        $certificateTemplateData['TEXT']['SUM']['VALUE'] = $couponSum;

//                        dump($certificateTemplateData);

                        $couponFile = GenerateCertificate::generateAction($certificateTemplateData);

                        $sendFields = [
                            "EVENT_NAME" => "CLAN_SEND_COUPON",
                            "LID" => "s1",
                            "C_FIELDS" => [
                                "USER_ID" => $user['ID'],
                                "EMAIL" => $user['EMAIL'],
                                "COUPON" => $props['COUPON']['VALUE'],
                                "COUPONSUM" => $couponSum,
                                "COUPON_IMG" => 'https://' . Option::get('main', 'server_name') . $product['PREVIEW_PICTURE'],
                            ],
                        ];
                        if ($propPdfId && $product['PROPERTY_GIFT_CERTIFICATE_PRINT_ENUM_ID'] == $propPdfId) {
                            $sendFields['FILE'] = [
                                Application::getDocumentRoot() . $couponFile['link']
                            ];
                        }

                        \Bitrix\Main\Mail\Event::send($sendFields);

                        dump($propPdfId, $couponFile, $sendFields);
                    }*/


                    if (!isset($props['COUPON'])) {
                        $coupon = \Bitrix\Sale\Internals\DiscountCouponTable::generateCoupon(true);
                        $addDb = \Bitrix\Sale\Internals\DiscountCouponTable::add(array(
                            'DISCOUNT_ID' => $product['PROPERTY_GIFT_CERTIFICATE_VALUE'],
                            'COUPON' => $coupon,
                            'TYPE' => \Bitrix\Sale\Internals\DiscountCouponTable::TYPE_ONE_ORDER,
                            'ACTIVE_FROM' => '',
                            'ACTIVE_TO' => '',
                            'MAX_USE' => 1,
                            'USER_ID' => '',
                            'DESCRIPTION' => ''
                        ));
                        if ($addDb->isSuccess()) {
                            $basketPropertyCollection->setProperty(array(
                                array(
                                    'NAME' => 'Купон',
                                    'CODE' => 'COUPON',
                                    'VALUE' => $coupon,
                                    'SORT' => 100,
                                ),
                            ));
                            $basketPropertyCollection->save();
                        }

                        if ($propPdfId && $product['PROPERTY_GIFT_CERTIFICATE_PRINT_ENUM_ID'] == $propPdfId && $user['EMAIL']) {
                            $certificateTemplateData['TEXT']['COUPON']['VALUE'] = $coupon;
                            $certificateTemplateData['TEXT']['SUM']['VALUE'] = $couponSum;
                            $couponFile = GenerateCertificate::generateAction($certificateTemplateData);
                            $sendFields = [
                                "EVENT_NAME" => "CLAN_SEND_COUPON",
                                "LID" => "s1",
                                "C_FIELDS" => [
                                    "USER_ID" => $user['ID'],
                                    "EMAIL" => $user['EMAIL'],
                                    "COUPON" => $coupon,
                                    "COUPONSUM" => $couponSum,
                                    "COUPON_IMG" => 'https://' . Option::get('main', 'server_name') . $product['PREVIEW_PICTURE'],
                                ],
                                "FILE" => [
                                    Application::getDocumentRoot() . $couponFile['link']
                                ],
                            ];
                            \Bitrix\Main\Mail\Event::send($sendFields);
                        }

                        if (!empty($user['PERSONAL_PHONE']) && file_exists($_SERVER['DOCUMENT_ROOT'] . '/include/sms_templates/certificate.php')) {
                            $template = file_get_contents($_SERVER['DOCUMENT_ROOT'] . '/include/sms_templates/certificate.php');
                            $template = str_replace('#COUPON#', $coupon, $template);
                            $template = str_replace('#COUPONSUM#', $couponSum, $template);
                            Loader::includeModule('rarus.sms4b');
                            try {
                                $sms4b = new \Csms4b();
                                $message = $template;
                                $to = $user['PERSONAL_PHONE'];
                                $sender = 'clanbeauty';
                                $sms4b->sendSingleSms($message, $to, $sender);
                            } catch (\Rarus\Sms4b\Exceptions\Sms4bException $e) {
                                AddMessage2Log($e->getMessage());
                            }
                        }
                    }
                }
            }
        }
        //die();
    }

    public static function AddBonusesForOrderDelivery(\Bitrix\Sale\Order $order)
    {
        if (!$order->isPaid() || self::$orderDeliveryBonusesEnrolled) {
            return;
        }

        $bonusPointsFromOrderDeliveryAmount = \Bitrix\Main\Config\Option::get('wl.snailshop', 'bonus_points_from_order_delivery_amount');
        $bonusPointsFromOrderDeliveryAmountMinOrderSum = \Bitrix\Main\Config\Option::get('wl.snailshop', 'bonus_points_from_order_delivery_amount_min_order_sum');
        $bonusPointsFromOrderDeliveryAmountDateBeginning = strtotime(\Bitrix\Main\Config\Option::get('wl.snailshop', 'bonus_points_from_order_delivery_amount_date_beginning'));
        $bonusPointsFromOrderDeliveryAmountDateEnd = strtotime(\Bitrix\Main\Config\Option::get('wl.snailshop', 'bonus_points_from_order_delivery_amount_date_end'));

        $today = strtotime(date("d.m.y"));

        if ($bonusPointsFromOrderDeliveryAmount == "Y" && $today >= $bonusPointsFromOrderDeliveryAmountDateBeginning && $today <= $bonusPointsFromOrderDeliveryAmountDateEnd) {


            $orderPrice = $order->getPrice();
            $orderDeliveryPrice = $order->getDeliveryPrice();
            $orderPriceWithoutDelivery = $orderPrice - $orderDeliveryPrice;

            if ($orderPriceWithoutDelivery >= $bonusPointsFromOrderDeliveryAmountMinOrderSum && $order->getSumPaid() == $order->getPrice() && $orderDeliveryPrice != 0) {
                $descriptionForUpdateAccount = "Начислять бонусные баллы равные сумме доставки заказа";

                \CSaleUserAccount::UpdateAccount(
                    $order->getUserId(),
                    $orderDeliveryPrice,
                    "RUB",
                    $descriptionForUpdateAccount,
                    $order->getId()
                );

                self::$orderDeliveryBonusesEnrolled = true;
            }
        }
    }
}
